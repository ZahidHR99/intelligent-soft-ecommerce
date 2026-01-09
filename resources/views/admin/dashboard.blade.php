@extends('admin.layouts.app')

@section('title', 'Home')

@section('content')

<div class="p-4 lg:p-8 space-y-8">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white p-6 rounded-2xl border border-slate-100 card-hover shadow-sm">
            <div class="flex justify-between items-start">
                <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center text-blue-600">
                    <i class="fas fa-user-graduate text-xl"></i>
                </div>
                <span class="text-green-500 text-xs font-bold">+12% <i class="fas fa-arrow-up"></i></span>
            </div>
            <h3 class="mt-4 text-slate-500 text-sm font-medium">Total Students</h3>
            <p class="text-2xl font-bold text-slate-900">2,450</p>
        </div>
        <div class="bg-white p-6 rounded-2xl border border-slate-100 card-hover shadow-sm">
            <div class="flex justify-between items-start">
                <div class="w-12 h-12 bg-purple-50 rounded-xl flex items-center justify-center text-purple-600">
                    <i class="fas fa-chalkboard-teacher text-xl"></i>
                </div>
                <span class="text-slate-400 text-xs font-bold">Stable</span>
            </div>
            <h3 class="mt-4 text-slate-500 text-sm font-medium">Active Teachers</h3>
            <p class="text-2xl font-bold text-slate-900">84</p>
        </div>
        <div class="bg-white p-6 rounded-2xl border border-slate-100 card-hover shadow-sm">
            <div class="flex justify-between items-start">
                <div class="w-12 h-12 bg-orange-50 rounded-xl flex items-center justify-center text-orange-600">
                    <i class="fas fa-dollar-sign text-xl"></i>
                </div>
                <span class="text-red-500 text-xs font-bold">-2% <i class="fas fa-arrow-down"></i></span>
            </div>
            <h3 class="mt-4 text-slate-500 text-sm font-medium">Monthly Revenue</h3>
            <p class="text-2xl font-bold text-slate-900">$12,840</p>
        </div>
        <div class="bg-white p-6 rounded-2xl border border-slate-100 card-hover shadow-sm">
            <div class="flex justify-between items-start">
                <div class="w-12 h-12 bg-green-50 rounded-xl flex items-center justify-center text-green-600">
                    <i class="fas fa-check-circle text-xl"></i>
                </div>
                <span class="text-green-500 text-xs font-bold">98%</span>
            </div>
            <h3 class="mt-4 text-slate-500 text-sm font-medium">Avg. Attendance</h3>
            <p class="text-2xl font-bold text-slate-900">94.2%</p>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-8">
        <div class="xl:col-span-2 bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
            <div class="p-6 border-b border-slate-50 flex justify-between items-center">
                <h3 class="font-bold text-slate-800">Recent Student Enrollment</h3>
                <button class="text-blue-600 text-sm font-semibold">View All</button>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-slate-50 text-slate-500 text-[11px] uppercase tracking-wider">
                        <tr>
                            <th class="px-6 py-4">Student Name</th>
                            <th class="px-6 py-4">ID</th>
                            <th class="px-6 py-4">Course</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4">Action</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm divide-y divide-slate-100">
                        <tr class="hover:bg-slate-50 transition">
                            <td class="px-6 py-4 font-medium text-slate-900">Ariful Islam</td>
                            <td class="px-6 py-4">#EDU-992</td>
                            <td class="px-6 py-4">Computer Science</td>
                            <td class="px-6 py-4"><span class="px-2 py-1 bg-green-100 text-green-700 rounded-full text-[10px] font-bold">Verified</span></td>
                            <td class="px-6 py-4"><button class="text-slate-400 hover:text-blue-600"><i class="fas fa-ellipsis-h"></i></button></td>
                        </tr>
                        <tr class="hover:bg-slate-50 transition">
                            <td class="px-6 py-4 font-medium text-slate-900">Habiba Begum</td>
                            <td class="px-6 py-4">#EDU-104</td>
                            <td class="px-6 py-4">Mathematics</td>
                            <td class="px-6 py-4"><span class="px-2 py-1 bg-yellow-100 text-yellow-700 rounded-full text-[10px] font-bold">Pending</span></td>
                            <td class="px-6 py-4"><button class="text-slate-400 hover:text-blue-600"><i class="fas fa-ellipsis-h"></i></button></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>
@endsection
