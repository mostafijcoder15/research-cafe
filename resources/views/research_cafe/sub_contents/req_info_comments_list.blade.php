@extends('applicant.sub_contents.base')
@section('main')
 @if(count($requirement_comments) > 0)

 <div class="card p-3 rounded border-0" style="background-color: #ffffff; color: #141639c4;">
    <div class="col-md-12">
        <div class="row">
            <div class="table-responsive">
                <table class="table table-bordered list_table">
                    <thead>
                        <tr>
                            <th>Comments</th>
                            <th>Created at</th>

                        </tr>
                    </thead>
                    @foreach($requirement_comments as $row)
                    <tbody>
                        <tr>
                            <td style="font-size: 11px;">{{$row->remarks}}</td>
                            <td style="font-size: 11px;">
                                @if(!empty($row->created_at)){{utc_to_ltz($row->created_at, 'd M Y g:i A', local_tz($user))}} @else @endif
                            </td>
                    </tbody>
                    @endforeach
                </table>
            </div>

        </div>
    </div>
</div>

@endif
@endsection
<script>
    $('[data-toggle="tooltip"]').tooltip();
</script>
