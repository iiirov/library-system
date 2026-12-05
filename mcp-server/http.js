#!/usr/bin/env node
/**
 * Library System MCP server (Streamable HTTP transport).
 * Same tools as index.js, but reachable over HTTP at /mcp.
 *
 * Env: LIBRARY_API_URL (default http://127.0.0.1:8000/api), LIBRARY_EMAIL, LIBRARY_PASSWORD
 */
import express from "express";
import { McpServer } from "@modelcontextprotocol/sdk/server/mcp.js";
import { StreamableHTTPServerTransport } from "@modelcontextprotocol/sdk/server/streamableHttp.js";
import { z } from "zod";

const API = (process.env.LIBRARY_API_URL || "http://127.0.0.1:8000/api").replace(/\/$/, "");
let token = null;

async function login() {
  const res = await fetch(`${API}/login`, {
    method: "POST",
    headers: { "Content-Type": "application/json", Accept: "application/json" },
    body: JSON.stringify({
      email: process.env.LIBRARY_EMAIL,
      password: process.env.LIBRARY_PASSWORD,
      device_name: "mcp-server",
    }),
  });
  if (!res.ok) throw new Error(`Login failed (${res.status})`);
  token = (await res.json()).token;
}

async function api(path, options = {}, retry = true) {
  if (!token) await login();
  const res = await fetch(`${API}${path}`, {
    ...options,
    headers: {
      "Content-Type": "application/json",
      Accept: "application/json",
      Authorization: `Bearer ${token}`,
    },
  });
  if (res.status === 401 && retry) {
    token = null;
    return api(path, options, false);
  }
  const body = await res.json();
  if (!res.ok) throw new Error(body.message || `API error ${res.status}`);
  return body;
}

const text = (data) => ({ content: [{ type: "text", text: JSON.stringify(data, null, 2) }] });
const failure = (e) => ({ isError: true, content: [{ type: "text", text: e.message }] });

function createServer() {
  const server = new McpServer({ name: "library-system", version: "1.0.0" });

  server.tool(
    "search_books",
    "Search the library catalogue by title, author or ISBN.",
    { query: z.string().describe("Search text"), only_available: z.boolean().optional() },
    async ({ query, only_available }) => {
      try {
        const flag = only_available ? "&available=1" : "";
        return text((await api(`/books?q=${encodeURIComponent(query)}${flag}`)).data);
      } catch (e) { return failure(e); }
    },
  );

  server.tool(
    "get_book",
    "Get full details and availability of one book by its id.",
    { book_id: z.number().int() },
    async ({ book_id }) => {
      try { return text((await api(`/books/${book_id}`)).data); } catch (e) { return failure(e); }
    },
  );

  server.tool(
    "list_loans",
    "List loans (staff see all, members see their own). Optional status: borrowed | overdue.",
    { status: z.enum(["borrowed", "overdue"]).optional() },
    async ({ status }) => {
      try { return text((await api(`/loans${status ? `?status=${status}` : ""}`)).data); } catch (e) { return failure(e); }
    },
  );

  server.tool(
    "issue_loan",
    "Issue a book loan to a member (librarian/admin accounts only).",
    { user_id: z.number().int(), book_id: z.number().int(), days: z.number().int().min(1).max(60).optional() },
    async (args) => {
      try { return text((await api("/loans", { method: "POST", body: JSON.stringify(args) })).data); } catch (e) { return failure(e); }
    },
  );

  server.tool(
    "return_loan",
    "Mark a loan as returned and calculate any fine (librarian/admin accounts only).",
    { loan_id: z.number().int() },
    async ({ loan_id }) => {
      try { return text((await api(`/loans/${loan_id}/return`, { method: "PATCH" })).data); } catch (e) { return failure(e); }
    },
  );

  return server;
}

const app = express();
app.use(express.json());

app.post("/mcp", async (req, res) => {
  try {
    const server = createServer();
    const transport = new StreamableHTTPServerTransport({ sessionIdGenerator: undefined });
    res.on("close", () => { transport.close(); server.close(); });
    await server.connect(transport);
    await transport.handleRequest(req, res, req.body);
  } catch (e) {
    console.error(e);
    if (!res.headersSent) {
      res.status(500).json({ jsonrpc: "2.0", error: { code: -32603, message: "Internal server error" }, id: null });
    }
  }
});

const notAllowed = (req, res) =>
  res.status(405).json({ jsonrpc: "2.0", error: { code: -32000, message: "Method not allowed." }, id: null });
app.get("/mcp", notAllowed);
app.delete("/mcp", notAllowed);

app.listen(3333, () => console.log("MCP on http://127.0.0.1:3333/mcp"));