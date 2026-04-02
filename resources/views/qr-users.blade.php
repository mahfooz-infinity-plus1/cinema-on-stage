@extends('layouts.admin')
@section('title', 'Manage QR Users')
@section('content')

<section class="section">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-dark text-white-all">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i class="fas fa-home"></i> Home</a></li>
            <li class="breadcrumb-item active" aria-current="page"><i class="fas fa-list"></i> Qr Users</li>
        </ol>
    </nav>
    <div class="card">
        <div class="card-header bg-dark text-white-all">
            <h4>Manage Qr Users</h4>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover datatable" style="width:100%;">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Country</th>
                            <th>State</th>
                            <th>City</th>
                            <th>Created At</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if($qrusers->count() > 0)
                            @foreach ($qrusers as $user)
                            <tr>
                                <td>{{ $user->id }}</td>
                                <td>{{ $user->country }}</td>
                                <td>{{ $user->state }}</td>
                                <td>{{ $user->city }}</td>
                                <td>{{ date('j F, Y, g:i a', strtotime($user->created_at)) }}</td>
                            </tr>
                            @endforeach
                        @else
                            <tr class="text-center">
                                <td class="text-danger" colspan="5">
                                    <h5>No Record Found.</h5>
                                </td>
                            </tr>
                        @endif
                    </tbody>
                    <tfoot>
                        <tr>
                            <th>#</th>
                            <th>Country</th>
                            <th>State</th>
                            <th>City</th>
                            {{-- <th>Created At</th> --}}
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
@endsection

@section('extrajs')
<script>
    $(document).ready(function() {
        $(".delete-object").click(function() {
            if (window.confirm("Are you sure, You want to Delete ? ")) {
                $("#blog_id").val($(this).attr("data-obj-id"));
                $(this).attr('disabled', 'disabled');
                $(this).html('<span class="fa fa-spinner fa-spin"></span> Loading...');
                $("#formDelete").submit();
            }
        });
    });
</script>
@endsection
