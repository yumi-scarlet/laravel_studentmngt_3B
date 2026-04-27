@extends('layouts.app')

@section('content')
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">{{ __('About us') }}</h1>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">{{ __('About us') }}</h5>

                            <p class="card-text">
                                {{ __('Sample static text page ') }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-body p-0">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>John Doe</td>
                                <td>johndoe@sample.com</td>
                            </tr>
                            <tr>
                                <td>Miko Capinpin</td>
                                <td>mikocapinpin@sample.com</td>
                            </tr>
                            <tr>
                                <td>Lourdan Dungo</td>
                                <td>lourdandungo@sample.com</td>
                            </tr>
                            <tr>
                                <td>Darnel Garcia</td>
                                <td>darnelgarcia@sample.com</td>
                            </tr>
                            <tr>
                                <td>Spiderman</td>
                                <td>spiderman@sample.com</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content -->
@endsection