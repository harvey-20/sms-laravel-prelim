<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            List of Subjects
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-full mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-none sm:rounded-lg border" style="padding: 50px">
                <a href="{{ route('subjects.form.store') }}" class="text-dark p-2 rounded-lg border justify-end" style="background-color: #2563eb; color: #fff">
                    + Add Subject
                </a>
                <hr class="mt-6 mb-6">

                <table class="table table-bordered p-2 w-full rounded-lg border">
                    <thead class="bg-gray rounded-lg">
                        <th class="bg-gray-200">#</th>
                        <th class="bg-gray-200 text-start">Code</th>
                        <th class="bg-gray-200 text-start">Title</th>
                        <th class="bg-gray-200 text-start">Description</th>
                        <th class="bg-gray-200">Department</th>
                        <th class="bg-gray-200">Lab Unit</th>
                        <th class="bg-gray-200">Lec Unit</th>
                        <th class="bg-gray-200">Total Unit</th>
                        <th class="bg-gray-200">Action</th>
                    </thead>
                    <tbody>
                        @forelse ($subjects as $index => $subject)
                            <tr class="border">
                                <td class="p-2 text-center border">{{ $index + 1 }}.</td>
                                <td class="p-2 border">{{ $subject->subject_code }}</td>
                                <td class="p-2 border">{{ $subject->subject_title }}</td>
                                <td class="p-2 border">{{ $subject->subject_description }}</td>
                                <td class="p-2 border text-center">{{ $subject->department->name }}</td>
                                <td class="p-2 border text-center">{{ $subject->subject_lab_unit }}</td>
                                <td class="p-2 border text-center">{{ $subject->subject_lec_unit }}</td>
                                <td class="p-2 border text-center">{{ $subject->subject_total_unit }}</td>
                                <td class="p-2 border text-center">
                                    <button class="p-1 border rounded-lg" style="background-color: orange; color: #fff; padding: 5px; padding-right: 10px; padding-left: 10px">Edit</button>
                                    <button class="p-1 border rounded-lg" style="background-color: red; color: #fff; padding: 5px; padding-right: 10px; padding-left: 10px">Delete</button>
                                </td>
                            </tr>
                        @empty
                            <tr class="border">
                                <td colspan="9" class="p-2 border text-center">No records found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
