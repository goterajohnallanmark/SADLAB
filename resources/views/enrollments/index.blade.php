@extends('layouts.master')
@section('title')
    Enrollment Management | Index
@endsection

@section('content')
    <div class="xl:col-span-6 col-span-12">
        <div class="md:flex block items-center justify-between mb-6 mt-[2rem] page-header-breadcrumb">
            <div class="my-auto">
                <h5 class="page-title text-[1.3125rem] font-medium text-defaulttextcolor mb-0">Subjects</h5>
                <nav>
                    <ol class="flex items-center whitespace-nowrap min-w-0">
                        <li class="text-[12px]">
                            <a class="flex items-center text-primary hover:text-primary" href="{{ route('subjects.index') }}">
                                Subjects
                                <i class="ti ti-chevrons-right flex-shrink-0 mx-3 overflow-visible text-textmuted rtl:rotate-180"></i>
                            </a>
                        </li>
                        <li class="text-[12px]">
                            <a class="flex items-center text-textmuted" href="{{ route('subjects.index') }}">Index</a>
                        </li>
                    </ol>
                </nav>
            </div>
        </div>

        <div class="box custom-box">
            <div class="box-header flex justify-between">
                <div class="box-title">Subject List</div>
                <div class="prism-toggle">
                    <a href="{{ route('subjects.create') }}" class="ti-btn !py-1 !px-2 ti-btn-primary !font-medium !text-[0.75rem]">
                        Add Subject
                        <i class="ri-book-2-line ms-2 inline-block align-middle"></i>
                    </a>
                </div>
            </div>

            @if ($subjects->count())
                <div class="box-body">
                    @if(session('success'))
                        <div id="successAlert" style="color: green; padding: 10px; margin-bottom: 20px; background-color: #d4edda; border: 1px solid #c3e6cb; border-radius: 4px;">
                            <strong>Success!</strong> {{ session('success') }}
                        </div>
                        <script>
                            setTimeout(function() {
                                var successAlert = document.getElementById('successAlert');
                                if (successAlert) successAlert.style.display = 'none';
                            }, 2000);
                        </script>
                    @endif

                    <div class="table-responsive">
                        <table class="table whitespace-nowrap table-bordered min-w-full">
                            <thead>
                                <tr class="border-b border-defaultborder">
                                    <th scope="col" class="text-start">Curriculum Name</th>
                                    <th scope="col" class="text-start">Subject Code</th>
                                    <th scope="col" class="text-start">Subject Name</th>
                                    <th scope="col" class="text-start">Units</th>
                                    <th scope="col" class="text-start">Description</th>
                                    <th scope="col" class="text-start">Status</th>
                
                                    <th scope="col" class="text-start">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($subjects as $subject)
                                    <tr class="hover:bg-gray-50">
                                        <td class="border border-gray-300 px-4 py-2">{{ $subject->curriculum_name }}</td>
                                        <td class="border border-gray-300 px-4 py-2">{{ $subject->code }}</td>
                                        <td class="border border-gray-300 px-4 py-2">{{ $subject->name }}</td>
                                        <td class="border border-gray-300 px-4 py-2">{{ $subject->units }}</td>
                                        <td class="border border-gray-300 px-4 py-2">{{ $subject->description }}</td>
                                        <td class="border border-gray-300 px-4 py-2">
                                            @if(($subject->status ?? 1) == 1)
                                                <span class="badge badge-success/10 text-success">Active</span>
                                            @else
                                                <span class="badge badge-danger/10 text-danger">Inactive</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="hstack gap-2 flex-wrap">
                                                <a aria-label="anchor" href="{{ route('subjects.edit', $subject->id) }}"
                                                   class="text-info text-[.875rem] leading-none">
                                                    <i class="ri-edit-line"></i>
                                                </a>

                                                <a aria-label="anchor" href="{{ route('subjects.destroy', $subject->id) }}"
                                                   onclick="event.preventDefault(); confirmDelete('{{ $subject->id }}');"
                                                   class="text-danger text-[.875rem] leading-none">
                                                    <i class="ri-delete-bin-5-line"></i>
                                                </a>

                                                <form id="delete-form-{{ $subject->id }}" action="{{ route('subjects.destroy', $subject->id) }}" method="POST" class="hidden">
                                                    @csrf
                                                    @method('DELETE')
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @else
                <p class="text-gray-500">No subjects found.</p>
            @endif

            <div class="box-footer hidden border-t-0"></div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function confirmDelete(subjectId) {
            Swal.fire({
                title: 'Are you sure?',
                text: 'This subject will be deleted permanently.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Yes, delete it',
                cancelButtonText: 'Cancel'
            }).then(function(result) {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + subjectId).submit();
                }
            });
        }
    </script>
@endpush