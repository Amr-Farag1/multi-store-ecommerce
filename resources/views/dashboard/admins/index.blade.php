 @extends('layouts.dashboard')

 @section('title', 'Admins')

 @section('breadcrumb')
 @parent
 @endsection

 @section('content')

 @if (auth('admin')->user()->super_admin === 1)
 <div class="mb-5">
     <a href="{{ route('dashboard.admins.create') }}"
         class="btn px-4 mx-2 btn-outline-primary">
         Create Admin
     </a>
 </div>
 @endif

 <x-alert />

 <form action="{{ URL::current() }}" method="get" class="d-flex justify-content-between mb-4">
     <x-form.input
         name="name"
         placeholder="Search by name"
         class="mx-2"
         :value="request('name')" />

     <select name="status" class="form-control mx-2">
         <option value="">All Statuses</option>
         <option value="active" @selected(request('status')=='active' )>Active</option>
         <option value="inactive" @selected(request('status')=='inactive' )>Inactive</option>
     </select>

     <button type="submit" class="btn btn-dark mx-2">Filter</button>
 </form>

 <table class="table">
     <thead>
         <tr>
             <th>ID</th>
             <th>Name</th>
             <th>Username</th>
             @if (auth('admin')->user()->super_admin === 1)
             <th>Email</th>
             @endif

             <th>Phone</th>
             <th>Status</th>
             <th>Created At</th>
         </tr>
     </thead>

     <tbody>
         @forelse ($admins as $admin)
         <tr>
             <td>{{ $admin->id }}</td>
             @if (auth('admin')->user()->super_admin === 1)
             <td>
                 <a href="{{ route('dashboard.admins.edit', $admin->id) }}">
                     {{ $admin->name }}
                 </a>
             </td>
             @else
             <td>{{ $admin->name }}</td>
             @endif

             <td>{{ $admin->username }}</td>
             @if (auth('admin')->user()->super_admin === 1)
             <td>{{ $admin->email }}</td>
             @endif
             <td>{{ $admin->phone_number }}</td>
             <td>{{ $admin->status }}</td>



             <td>{{ $admin->created_at }}</td>
             <td>
                 @if (auth('admin')->user()->super_admin === 1)
                 <a href="{{ route('dashboard.admins.edit', $admin->id) }}" class="btn btn-sm px-4 btn-outline-success">Edit</a>
                 @endif
             </td>
             <td>
                 @if (auth('admin')->user()->super_admin === 1)
                 <form action="{{ route('dashboard.admins.destroy', $admin->id) }}" method="post" enctype="multipart/form-data">
                     @csrf
                     @method('delete')
                     <button type="submit" class="btn btn-sm px-3 btn-outline-danger">Delete</button>
                 </form>
                 @endif
             </td>
         </tr>

         @empty
         <tr>
             <td colspan="2" class="text-center">
                 No admins found.
             </td>
         </tr>
         @endforelse
     </tbody>
 </table>

 {{ $admins->withQueryString()->links() }}

 @endsection
