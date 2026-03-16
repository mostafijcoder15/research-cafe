<form class="personal_form" action="{{route('admin.ajax-post',['name'=>'update_member_personal_info'])}}" method="POST">
    {{ csrf_field() }}
    <input type="hidden" name="id" value="{{ $editData->id }}">
    <div class="row">
        <div class="col-md-6 form-group mb-3">
            <label class="form-label">First Name</label>
            <input type="text" name="first_name" class="form-control" id="f-name" value="{{ $editData->first_name }}">
        </div>
        <div class="col-md-6 form-group mb-3">
            <label class="form-label">Last Name</label>
            <input type="text" name="last_name" class="form-control" id="f-name" value=" {{ $editData->last_name }}">
        </div>
        <div class="col-md-6 form-group mb-3">
            <label class="form-label">Email Address</label>
            <input type="email" name="email" id="f-email" class="form-control" value="{{ $editData->email }}">
        </div>
        <div class="col-md-6 form-group mb-3">
            <label class="form-label">Date of Birth</label>
            <input type="text" name="dob" id="dob" class="form-control dob" value="{{ date('d-m-Y', strtotime($editData->dob))}}">
        </div>
        <div class="col-md-6 form-group mb-3">
            <label class="form-label">Gender</label>
            <select id="f-gender" name="gender" class="form-control">
                <option selected disabled>Select one</option>
                <option value="male" {{ $editData->gender == 'male' ? 'selected' : ''}}>Male</option>
                <option value="female" {{ $editData->gender =='female' ? 'selected' : '' }}>Female</option>
                <option value="non_binary" {{ $editData->gender =='non_binary' ? 'selected' : '' }}>Non-binary</option>
                <option value="prefer_not_to_say" {{ $editData->gender =='prefer_not_to_say' ? 'selected' : '' }}>Prefer not to say</option>
            </select>
        </div>
        <div class="col-md-6 form-group">
            <label class="form-label">Nationality</label>
            <select id="f-nationality" name="nationality" class="form-control">
                <option selected disabled>Select one</option>
                @foreach($countries as $country)
                    <option value="{{ $country->id }}" {{ $editData->nationality == $country->id ? 'selected' : '' }}>{{ $country->name }}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="btn-box">
        <button class="btn-rc btn-rc-cancel edit-personal-box-close">Cancel</button>
        <button class="btn-rc btn-rc-primary">Save Changes</button>
    </div>
</form>
<script>
    $(document).ready(function() {
        $('.personal_form').on('submit', function(e){
            e.preventDefault();
            var self = $(this);
            ajax_form(self, function(res){
                window.location.reload();
            });
        });

        $(".edit-personal-box-close").click(function () {
            $("#personal_form").html('');
            $(".personal-box").show();
        });

        $(".dob").flatpickr({
            dateFormat: 'd-m-Y',
            maxDate: "today",
        });
    });
</script>

