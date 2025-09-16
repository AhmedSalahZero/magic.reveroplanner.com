@extends('layouts.view_layout')
@section('tab_content')
    <div class="table-responsive">

        <table class="table table-hover text-center" style="width: 100%;">
            
            <thead>
                <tr class="tr-color">
                    <th class="tr-color">{{__('Description') }}</th>
                    <th class="tr-color">{{__('Value')}}</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <th colspan="2" class="share_header"> {{__("Project Info")}}</th>
                </tr>

                <tr class="tr-color">
                    <th class="tr-color">{{__('Project Start Date')}}</th>
                    <td class="h5 text-dark td-style">{{isset($project->start_date) ?date('M-Y',strtotime($project->start_date)) : '-' }}</td>
                </tr>
                <tr class="tr-color">
                    <th class="tr-color">{{__('Project End Date')}}</th>
                    <td class="h5 text-dark td-style">{{ $project->ProjectEndDate ?? '-' }}</td>
                </tr>
                <tr class="tr-color">
                    <th class="tr-color">{{__('Selling Start Date')}}</th>
                    <td class="h5 text-dark td-style">{{isset($project->selling_start_date) ?date('M-Y',strtotime($project->selling_start_date)): '-' }}</td>
                </tr>
                <tr class="tr-color">
                    <th class="tr-color">{{__('Country')}}</th>
                    <td class="h5 text-dark td-style">{{$project->country->lang_name ?? '-'}}</td>
                </tr>
                <tr class="tr-color">
                    <th class="tr-color">{{__('City')}}</th>
                    <td class="h5 text-dark td-style">{{$project->city->lang_name ?? '-'}}</td>
                </tr>

                <tr class="tr-color">
                    <th class="tr-color">{{__('Region')}}</th>
                    <td class="h5 text-dark td-style">{{$project->region->lang_name ?? '-'}}</td>
                </tr>

                <tr class="tr-color">
                    <th class="tr-color">{{__('Required  Investment Of Return')}} %</th>
                    <td class="h5 text-dark td-style">{{$project->return_rate}} %</td>
                </tr>



                <tr>
                    <th colspan="2" class="share_header">  {{__('Project Land & Permissions')}}</th>
                </tr>

                <tr class="tr-color">
                    <th class="tr-color">{{__("Land Area")}}</th>
                    <td class="h5 text-dark td-style">{{number_format($project->land_area)??0}} </td>
                </tr>
                <tr class="tr-color">
                    <th class="tr-color">{{__("Land Cost")}}</th>
                    <td class="h5 text-dark td-style">{{number_format($project->land_cost)??0}} </td>
                </tr>
                <tr class="tr-color">
                    <th class="tr-color">{{__("Design & Drawing Cost")}}</th>
                    <td class="h5 text-dark td-style">{{number_format($project->design_drawing_cost)??0}} </td>
                </tr>
                <tr class="tr-color">
                    <th class="tr-color">{{__("Offical Permisions Cost")}}</th>
                    <td class="h5 text-dark td-style">{{number_format($project->offical_permissions)??0}} </td>
                </tr>


                <tr>
                    <th colspan="2" class="share_header">  {{__('Land Payment')}}</th>
                </tr>

                <tr class="tr-color">
                    <th class="tr-color">{{__("Down Payment")}} %</th>
                    <td class="h5 text-dark td-style">{{number_format($project->down_payment,2)??0}} % </td>
                </tr>
                <tr class="tr-color">
                    <th class="tr-color">{{__("Balance Rate")}} %</th>
                    <td class="h5 text-dark td-style">{{number_format($project->balance_rate,2)??0}} % </td>
                </tr>
                <tr class="tr-color">
                    <th class="tr-color">{{__("Installment Count")}}</th>
                    <td class="h5 text-dark td-style">{{$project->installment_count ??'-'}} </td>
                </tr>
                <tr class="tr-color">
                    <th class="tr-color">{{__("Installment Interval")}}</th>
                    <td class="h5 text-dark td-style">{{__(ucfirst($project->balance_rate_interval ??'-'))}} </td>
                </tr>
                <tr class="tr-color">
                    <th class="tr-color">{{__("Interest Rate")}} %</th>
                    <td class="h5 text-dark td-style">{{number_format($project->interest_rate,2)??0}} % </td>
                </tr>





                <tr>
                    <th colspan="2" class="share_header">  {{__('Project Mix & Use')}}</th>
                </tr>

                @foreach ($saleable_areas as $service)
                    <?php
                        $service_name =ucwords( $service);
                        $name = $service_name . ' Saleable Area';
                    ?>
                        <tr class="tr-color">
                            <th class="tr-color">{{__($name)}}</th>
                            <td class="h5 text-dark td-style">{{number_format($project->$service)??0}} </td>
                        </tr>
                @endforeach
            </tbody>
        </table>
    </div>
{{-- </div> --}}
    <!-- Modal -->
    <div class="modal fade " id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header d-none">
                    <h5 class="modal-title" id="exampleModalLabel">Modal title</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body modal-text">

                    {{ __('Real Estate Vero Planner “REVERO” is a cloud base Financial Planning tool and Gap Analysis for Real Estate Projects Welcome to REVERO Magic Sheet') }}

                    <div class="clearfix"></div>

                    <button
                        class="btn btn-danger {{ app()->getLocale() == 'ar' ? 'float-left' : 'float-right' }} main-page-button"
                        data-dismiss="modal" aria-label="Close">{{ __('Close') }}</button>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script>
        $(document).ready(function() {
            $('#exampleModal').modal('show');
        });

    </script>
@endsection
