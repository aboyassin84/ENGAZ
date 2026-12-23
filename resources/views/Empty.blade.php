@extends('layouts.app')
@section('title', 'Examped')

@section('content')
    <div class="container">
        <div class="col-md-12">
            <div class="card">
                <div class="alert text-white text-center fw-bold bg-dark">>قائمة </div>
                <div class="card-body">


                     @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif


                    <div class="table-responsive">
                        <table id="" class="table table-bordered table-striped table-hover text-center DataTable">
                            <thead class="table-dark text-center">
                                <tr class="text-center">
                                    <th class="text-center">#</th>
                                    
                                </tr>
                            </thead>
                            <tbody>
                                
                                    <tr>
                                        {{-- <td>{{ $loop->iteration }}</td> --}}

                                    </tr>
                                
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
