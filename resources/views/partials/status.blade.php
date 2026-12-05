@php($s = $loan->display_status)
<span class="badge text-bg-{{ ['borrowed' => 'primary', 'overdue' => 'danger', 'returned' => 'success'][$s] }}">{{ __('messages.'.$s) }}</span>
