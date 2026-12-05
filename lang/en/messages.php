<?php

return [
    'app_name' => 'Library System',
    'main_navigation' => 'Main navigation',
    'skip_to_content' => 'Skip to main content',
    'increase_text' => 'Increase text size',
    'decrease_text' => 'Decrease text size',
    'high_contrast' => 'Toggle high contrast',
    'welcome' => 'Welcome, :name',

    'dashboard' => 'Dashboard', 'books' => 'Books', 'authors' => 'Authors', 'categories' => 'Categories',
    'loans' => 'Loans', 'users' => 'Users',
    'login' => 'Login', 'logout' => 'Logout', 'register' => 'Register',
    'email' => 'Email', 'password' => 'Password', 'confirm_password' => 'Confirm password', 'remember' => 'Remember me',
    'name' => 'Name', 'phone' => 'Phone', 'role' => 'Role', 'membership_number' => 'Membership no.',
    'admin' => 'Admin', 'librarian' => 'Librarian', 'member' => 'Member',

    'actions' => 'Actions', 'add' => 'Add', 'edit' => 'Edit', 'delete' => 'Delete', 'save' => 'Save', 'cancel' => 'Cancel',
    'search' => 'Search', 'all' => 'All', 'back' => 'Back', 'view' => 'View', 'no_records' => 'No records found.',
    'confirm_delete' => 'Are you sure you want to delete this record?',

    'title' => 'Title', 'isbn' => 'ISBN', 'category' => 'Category', 'publisher' => 'Publisher', 'year' => 'Year',
    'copies' => 'Total copies', 'available' => 'Available', 'description' => 'Description', 'author_s' => 'Author(s)',
    'nationality' => 'Nationality', 'biography' => 'Biography',

    'book' => 'Book', 'loaned_at' => 'Loaned on', 'due_at' => 'Due on', 'returned_at' => 'Returned on', 'fine' => 'Fine (SAR)',
    'status' => 'Status', 'borrowed' => 'Borrowed', 'overdue' => 'Overdue', 'returned' => 'Returned',
    'issue_loan' => 'Issue loan', 'return_book' => 'Return', 'loan_days' => 'Loan period (days)',

    'total_titles' => 'Titles', 'total_copies' => 'Total copies', 'members' => 'Members', 'active_loans' => 'Active loans',
    'overdue_loans' => 'Overdue loans', 'fines_collected' => 'Fines (SAR)',
    'my_active_loans' => 'My active loans', 'my_overdue' => 'My overdue', 'my_history' => 'Books returned', 'my_fines' => 'My fines (SAR)',
    'loans_per_month' => 'Loans per month', 'books_per_category' => 'Books per category', 'loan_status' => 'Loan status',
    'recent_loans' => 'Recent loans',

    'saved' => 'Saved successfully.', 'deleted' => 'Deleted successfully.',
    'loan_issued' => 'Loan issued successfully.', 'book_returned' => 'Book returned successfully.',
    'no_copies' => 'No copies of this book are currently available.',
    'max_loans' => 'This member already has the maximum of :max active loans.',
    'already_returned' => 'This loan has already been returned.',
    'cannot_delete_book' => 'This book has loan history and cannot be deleted.',
    'cannot_delete_category' => 'This category still contains books.',
    'cannot_delete_user' => 'This user has loan history and cannot be deleted.',
    'cannot_delete_self' => 'You cannot delete your own account.',
    'cannot_demote_self' => 'You cannot remove your own admin role.',
    'cannot_reduce_copies' => 'Total copies cannot be lower than the :count copies currently on loan.',
    'invalid_credentials' => 'These credentials do not match our records.',

    'telegram_link' => 'Telegram bot',
    'generate_code' => 'Generate Telegram link code',
    'telegram_code_hint' => 'Send this to the bot: /link :code',
];
