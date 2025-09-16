@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header text-center" style="color: black"> <h3>{{ __('USERS PROJECTS') }}</h3> </div>


                        @foreach ($users as $user)
                        <?php $projects = $user->projects; ?>
                        <?php
                        $count =0;
                            foreach ($user->projects as  $project) {
                                (!isset($project->expensesPlan)) ?: $count++ ;
                            }
                        ?>
                            <h5 style="color: black">
                                Num Of Projects : {{count($projects)}}
                            </h5>
                            <h5 style="color: black">
                                Complete Projects : {{$count}}
                            </h5>
                            <h5 style="color: black">
                                User E-mail  : {{$user->email}}
                            </h5>
                            <h5 style="color: black">
                                Company Name : {{$user->company_name ?? "-"}}
                            </h5>
                            <h5 style="color: black">
                                User Last Login : [ {{(isset($user->last_login)) ? date('d-M-Y',strtotime($user->last_login)) : "-" }} ]
                            </h5>
                            <table border="3" style="color: black;text-align: center">
                                <thead>
                                    <th style="background-color: rgb(155, 174, 192)">User Name</th>
                                    <th style="background-color: rgb(155, 174, 192)">{{ $user->name }} {{ $user->last_name }}   [ {{date('d-M-Y',strtotime($user->created_at))}} ]</th>

                                    <th style="background-color: rgb(155, 174, 192)">Mobile</th>
                                    <th style="background-color: rgb(155, 174, 192)">Date</th>
                                </thead>
                                <tbody>

                                    @if (count($projects) == 0)
                                    <tr>
                                        <th colspan="3"  >No Projects Where Found </th>
                                    </tr>
                                    @else
                                        @foreach ($user->projects as $project)
                                            <?php $sharing_link =   App\Sharing::where('project_land_id',$project->id)->where('closed',0)->first(); ?>
                                            <tr>
                                                <th style="background-color: rgb(155, 174, 192)">{{ $project->name }} </th>
                                                <td><b>
                                                    @if (isset($sharing_link))
                                                        <a href="{{  route('project_info.view', [$sharing_link->link_code])  }}"> View Project </a>
                                                    @else
                                                        -
                                                    @endif
                                                    </b> </td>
                                                <td>{{ $user->mobile ?? '-' }}</td>
                                                <td>{{date('d-M-Y',strtotime($project->created_at))}}</td>
                                            </tr>
                                        @endforeach
                                    @endif

                                </tbody>
                            </table>
                            <br>
                            <br>
                        @endforeach

                </div>
            </div>
        </div>
    </div>
@endsection
