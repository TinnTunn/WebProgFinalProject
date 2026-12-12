@extends('layout.master')

@section('title', __('messages.user_title'))

@section('konten')
<div class="col-12">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h1 class="page-title">{{ __('messages.user_title') }}</h1>

        <div class="d-flex flex-wrap gap-2">
            <form action="/user" method="get" class="d-flex gap-2">
                <select name="role" class="form-select">
                    <option value="">{{ __('messages.all_roles') }}</option>
                    @foreach (['admin', 'penjual', 'pembeli'] as $r)
                        <option value="{{ $r }}" {{ request('role') == $r ? 'selected' : '' }}>{{ __('messages.role_'.$r) }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-sm btn-outline-secondary">{{ __('messages.filter') }}</button>
            </form>
            <a href="/user/create" class="btn btn-primary btn-sm">+ {{ __('messages.user_add') }}</a>
        </div>
    </div>

    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">{{ __('messages.name') }}</th>
                    <th scope="col">{{ __('messages.email') }}</th>
                    <th scope="col">{{ __('messages.phone') }}</th>
                    <th scope="col">{{ __('messages.role') }}</th>
                    <th scope="col">{{ __('messages.action') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $u)
                    <tr>
                        <th scope="row">{{ $loop->iteration }}</th>
                        <td>{{ $u->name }}</td>
                        <td>{{ $u->email }}</td>
                        <td>{{ $u->phone ?? '-' }}</td>
                        <td>{{ __('messages.role_'.$u->role) }}</td>
                        <td class="text-nowrap">
                            <a href="/user/edit/{{ $u->id }}" class="btn btn-sm btn-outline-secondary">{{ __('messages.btn_edit') }}</a>
                            @if ($u->id != Auth::id())
                                <form action="/user/delete/{{ $u->id }}" method="post" class="d-inline"
                                    onsubmit="return confirm('{{ __('messages.confirm_delete') }}')">
                                    @csrf
                                    @method('delete')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">{{ __('messages.btn_delete') }}</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">{{ __('messages.no_data') }}</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
