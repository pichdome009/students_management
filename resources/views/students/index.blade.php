@extends('layouts.app')

@section('content')
<div class="card">

    {{-- Header --}}
    <div class="card-header">
        <div style="display:flex; align-items:center;">
            <h1 class="page-title">Students</h1>
            <span class="count-pill">{{ $students->total() }} total</span>
        </div>
        <a href="{{ route('students.create') }}" class="btn-add">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Add Student
        </a>
    </div>

    <div class="card-body">

        {{-- Alert --}}
        @if(session('success'))
        <div class="alert-success-custom">
            <span>{{ session('success') }}</span>
            <button onclick="this.parentElement.remove()"
                    style="background:none;border:none;color:#15803d;cursor:pointer;font-size:16px;line-height:1;">
                &times;
            </button>
        </div>
        @endif

        {{-- Search --}}
        <form method="GET" action="{{ route('students.index') }}" class="search-wrap">
            <input
                type="text"
                name="search"
                class="search-input"
                placeholder="Search by name, email, age or phone..."
                value="{{ request('search') }}"
                autocomplete="off"
            >
            <button type="submit" class="btn-search">Search</button>
            @if(request('search'))
                <a href="{{ route('students.index') }}" class="btn-clear">Clear</a>
            @endif
        </form>

        {{-- Table --}}
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th style="width:52px">#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th style="width:70px">Age</th>
                        <th>Phone</th>
                        <th style="width:110px; text-align:right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($students as $student)
                    <tr>
                        <td><span class="id-badge">{{ $student->id }}</span></td>
                        <td><span class="student-name">{{ $student->name }}</span></td>
                        <td><span class="student-email">{{ $student->email }}</span></td>
                        <td><span class="age-val">{{ $student->age ?? '—' }}</span></td>
                        <td><span class="phone-val">{{ $student->phone ?? '—' }}</span></td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('students.edit', $student->id) }}" class="btn-edit">Edit</a>
                                <form action="{{ route('students.destroy', $student->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Delete {{ addslashes($student->name) }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-delete">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6">
                            <div class="empty-state">
                                <div class="empty-state-icon">&#9898;</div>
                                <p>No students found</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($students->hasPages())
        <div class="pagination-wrap">
            <span class="pagination-info">
                Showing {{ $students->firstItem() }}–{{ $students->lastItem() }}
                of {{ $students->total() }} results
            </span>

            <div class="pagination-links">
                {{-- Prev --}}
                <a href="{{ $students->previousPageUrl() }}"
                   class="page-btn {{ $students->onFirstPage() ? 'disabled' : '' }}">
                    &#8249;
                </a>

                {{-- Pages --}}
                @foreach($students->getUrlRange(1, $students->lastPage()) as $page => $url)
                    <a href="{{ $url }}"
                       class="page-btn {{ $students->currentPage() == $page ? 'active' : '' }}">
                        {{ $page }}
                    </a>
                @endforeach

                {{-- Next --}}
                <a href="{{ $students->nextPageUrl() }}"
                   class="page-btn {{ !$students->hasMorePages() ? 'disabled' : '' }}">
                    &#8250;
                </a>
            </div>
        </div>
        @endif

    </div>
</div>
@endsection