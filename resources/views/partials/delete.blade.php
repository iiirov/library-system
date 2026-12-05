<form method="POST" action="{{ $action }}" class="d-inline" onsubmit="return confirm(@json(__('messages.confirm_delete')))">
    @csrf @method('DELETE')
    <button class="btn btn-sm btn-outline-danger" aria-label="{{ __('messages.delete') }}"><i class="bi bi-trash" aria-hidden="true"></i></button>
</form>
