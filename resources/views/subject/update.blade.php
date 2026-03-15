{{-- filepath: c:\laragon\www\SADLAB\resources\views\subject\edit.blade.php --}}
@extends('layouts.master')
@section('title')
    Subject Management | Edit
@endsection

@section('content')
    <div class="xl:col-span-6 col-span-12">
        <div class="md:flex block items-center justify-between mb-6 mt-[2rem] page-header-breadcrumb">
            <div class="my-auto">
                <h5 class="page-title text-[1.3125rem] font-medium text-defaulttextcolor mb-0">Edit Subject</h5>
                <nav>
                    <ol class="flex items-center whitespace-nowrap min-w-0">
                        <li class="text-[12px]">
                            <a class="flex items-center text-primary hover:text-primary" href="{{ route('subjects.index') }}">
                                Subjects
                                <i class="ti ti-chevrons-right flex-shrink-0 mx-3 overflow-visible text-textmuted rtl:rotate-180"></i>
                            </a>
                        </li>
                        <li class="text-[12px]">
                            <a class="flex items-center text-textmuted" href="{{ route('subjects.edit', $subject->id) }}">Edit</a>
                        </li>
                    </ol>
                </nav>
            </div>
        </div>

        <div class="box custom-box">
            <div class="box-header">
                <div class="box-title">Edit Subject</div>
            </div>

            <form action="{{ route('subjects.update', $subject->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="box-body">
                    <div class="grid grid-cols-12 gap-4">
                        <div class="xl:col-span-6 col-span-12">
                            <label class="form-label">Curriculum Name</label>
                            <input type="text" name="curriculum_name" class="form-control" value="{{ old('curriculum_name', $subject->curriculum_name) }}" required>
                            @error('curriculum_name') <p class="text-danger mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="xl:col-span-6 col-span-12">
                            <label class="form-label">Subject Code</label>
                            <input type="text" name="code" class="form-control" value="{{ old('code', $subject->code) }}" required>
                            @error('code') <p class="text-danger mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="xl:col-span-6 col-span-12">
                            <label class="form-label">Subject Name</label>
                            <input type="text" name="name" class="form-control" value="{{ old('name', $subject->name) }}" required>
                            @error('name') <p class="text-danger mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="xl:col-span-4 col-span-12">
                            <label class="form-label">Units</label>
                            <input type="number" name="units" class="form-control" value="{{ old('units', $subject->units) }}" min="1" required>
                            @error('units') <p class="text-danger mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="xl:col-span-4 col-span-12">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-control">
                                <option value="1" {{ old('status', $subject->status) == 1 ? 'selected' : '' }}>Active</option>
                                <option value="0" {{ old('status', $subject->status) === '0' ? 'selected' : '' }}>Inactive</option>
                            </select>
                            @error('status') <p class="text-danger mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="xl:col-span-12 col-span-12">
                            <label class="form-label">Description</label>
                            <textarea name="description" rows="4" class="form-control">{{ old('description', $subject->description) }}</textarea>
                            @error('description') <p class="text-danger mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>

                <div class="box-footer">
                    <button type="submit" class="ti-btn ti-btn-primary">Update Subject</button>
                    <a href="{{ route('subjects.index') }}" class="ti-btn ti-btn-light">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection