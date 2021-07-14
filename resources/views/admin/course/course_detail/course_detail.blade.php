@extends('admin.layout.blank')


@section('inline_css')

@endsection

@section('page_title')
Course Detail Manager
@endsection

@section('page_heading')
<h3 class="mt-2">
    Course Detail Manager
</h3>
{{-- <ol class="breadcrumb mb-4">
    <li class="breadcrumb-item active">Dashboard</li>
    <li class="breadcrumb-item active">Group Master</li>
</ol> --}}
@endsection


@section('content')

<div class="row">
    <!-- begin col-6 -->
    <div class="col-lg-12">
        <!-- begin panel -->
        <div class="panel panel-primary" data-sortable-id="form-stuff-1">
            <!-- begin panel-heading -->
            <div class="panel-heading">
                {{-- @if ($errors->any())

                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                @endforeach
                </ul>
            </div>
            @endif --}}

        </div>
        <!-- end panel-heading -->
        <!-- begin panel-body -->
        <div class="panel-body">

            @if(isset($courseData))
            {!! Form::model($courseData, ['route' => ['admin.course-detail.update',
            encodeC($courseData->id)],'method'=>'post','enctype'=>'multipart/form-data']) !!}
            @method('PUT')
            @else
            {!! Form::open(['route'
            =>['admin.course-detail.store'],'method'=>'post','enctype'=>'multipart/form-data'])
            !!}
            @endif


            <div class="form-group row m-b-15">
                <label class="col-form-label col-md-2">Course Category
                    <i class="text-danger" data-toggle="tooltip" data-placement="top" title="Field is required.">*</i>

                </label>
                <div class="col-md-4">

                    {!! Form::select('cat_id', [null
                    =>'Select']+$courseCategory,
                    null,
                    ['id'=>'cat_id','class' =>
                    'form-control'])
                    !!}


                    @error('cat_id')
                    <p>
                        <small class="f-s-12 text-danger">
                            {{ $message }}
                        </small>
                    </p>
                    @enderror

                </div>

                <label class="col-form-label col-md-2">Course Type
                    <i class="text-danger" data-toggle="tooltip" data-placement="top" title="Field is required.">*</i>

                </label>
                <div class="col-md-4">
                    {!! Form::select('type_id', [null
                    =>'Select']+$courseType,
                    null,
                    ['id'=>'type_id','class' =>
                    'form-control'])
                    !!}


                    @error('course_grade')
                    <p>
                        <small class="f-s-12 text-danger">
                            {{$message}}
                        </small>
                    </p>
                    @enderror

                </div>

            </div>
            <div class="form-group row m-b-15">
                <label class="col-form-label col-md-2">Course Name
                    <i class="text-danger" data-toggle="tooltip" data-placement="top" title="Field is required.">*</i>

                </label>
                <div class="col-md-4">
                    {!! Form::text('course_name', null, ['class' => 'form-control
                    m-b-5','placeholder'=>'course_name','required'=>true,'maxlength'=>'191']) !!}


                    @error('course_name')
                    <p>
                        <small class="f-s-12 text-danger">
                            {{ $message }}
                        </small>
                    </p>
                    @enderror

                </div>

                <label class="col-form-label col-md-2">Course Grade
                    <i class="text-danger" data-toggle="tooltip" data-placement="top" title="Field is required.">*</i>

                </label>
                <div class="col-md-4">
                    {!! Form::text('course_grade', null, ['class' => 'form-control
                    m-b-5','placeholder'=>'course_grade','required'=>true,'maxlength'=>'191']) !!}


                    @error('course_grade')
                    <p>
                        <small class="f-s-12 text-danger">
                            {{$message}}
                        </small>
                    </p>
                    @enderror

                </div>

            </div>

            <div class="form-group row m-b-15">
                <label class="col-form-label col-md-2">Course Duration
                    <i class="text-danger" data-toggle="tooltip" data-placement="top" title="Field is required.">*</i>

                </label>
                <div class="col-md-4">
                    {!! Form::text('course_duration', null, ['class' => 'form-control
                    m-b-5','placeholder'=>'course_duration','required'=>true,'maxlength'=>'191']) !!}


                    @error('course_duration')
                    <p>
                        <small class="f-s-12 text-danger">
                            {{$message}}
                        </small>
                    </p>
                    @enderror

                </div>


                <label class="col-form-label col-md-2">Course Price
                    <i class="text-danger" data-toggle="tooltip" data-placement="top" title="Field is required.">*</i>

                </label>
                <div class="col-md-4">
                    {!! Form::number('course_price', null, ['class' => 'form-control
                    m-b-5','placeholder'=>'course_duration','required'=>true,'maxlength'=>'191']) !!}


                    @error('course_price')
                    <p>
                        <small class="f-s-12 text-danger">
                            {{$message}}
                        </small>
                    </p>
                    @enderror

                </div>
            </div>

            <div class="form-group row m-b-15">
                <label class="col-form-label col-md-2">Course YouTube Video Url
                </label>
                <div class="col-md-4">
                    {!! Form::text('course_video', null, ['class' => 'form-control
                    m-b-5','placeholder'=>'course_video','required'=>true,'maxlength'=>'191']) !!}


                    @error('course_video')
                    <p>
                        <small class="f-s-12 text-danger">
                            {{$message}}
                        </small>
                    </p>
                    @enderror

                </div>


                <label class="col-form-label col-md-2">Course Image
                    <i class="text-danger" data-toggle="tooltip" data-placement="top" title="Field is required.">*</i>

                </label>
                <div class="col-md-4">
                    <input type="file" name="course_image" id="" class="form-control" accept="image/*">

                    @error('course_image')
                    <p>
                        <small class="f-s-12 text-danger">
                            {{$message}}
                        </small>
                    </p>
                    @enderror

                </div>
            </div>


            <div class="form-group row m-b-15">
                <label class="col-form-label col-md-2">Course Prerequisite</label>
                <div class="col-md-10">
                    {!! Form::textarea('prerequisite', null, ['class' => 'form-control
                    m-b-5','placeholder'=>'','id'=>'prerequisite']) !!}

                </div>
            </div>
            <div class="form-group row m-b-15">
                <label class="col-form-label col-md-2">Course Short Description</label>
                <div class="col-md-10">
                    {!! Form::textarea('course_short_desc', null, ['class' => 'form-control
                    m-b-5','placeholder'=>'','id'=>'course_short_desc']) !!}

                </div>
            </div>
            <div class="form-group row m-b-15">
                <label class="col-form-label col-md-2">Course Long Description</label>
                <div class="col-md-10">
                    {!! Form::textarea('course_long_desc', null, ['class' => 'form-control
                    m-b-5','placeholder'=>'','id'=>'course_long_desc']) !!}

                </div>
            </div>


            <div class="form-group row m-b-15">
                <label class="col-md-2 col-form-label">Status</label>
                <div class="col-md-10">
                    <div class="radio radio-css is-valid radio-inline">
                        {!! Form::radio('status', '1', true,['id'=>'active']); !!}
                        <label for="active" class="mr-2">Active</label>

                        {!! Form::radio('status', '0', null,['id'=>'inactive']); !!}
                        <label for="inactive">Inactive</label>

                    </div>

                    @if($errors->has('status'))
                    <p>
                        <small class="f-s-12 text-danger">
                            {{$errors->first('status')}}
                        </small>
                    </p>
                    @endif

                </div>
            </div>


            <div class="form-group row m-b-15">
                <label class="col-md-2 col-form-label"></label>
                <div class="col-md-10">
                    <button type="submit" class="btn btn-primary m-r-5">
                        <i class="fa fa-lg fa-save "></i>
                        {{ isset($courseData)?'Update':'Save' }}
                    </button>
                    <a href="{{route('admin.course-detail.index')}}" class="btn btn-info ">
                        <i class="fa fa-lg  fa-arrow-alt-circle-left"></i>
                        Back
                    </a>
                </div>
            </div>

            {!! Form::close() !!}

        </div>
        <!-- end panel-body -->

    </div>
    <!-- end panel -->
</div>
<!-- end col-6 -->
</div>
<!-- end row -->
@endsection


@push('inline_js')
<!--:- add js code -:---->

<script src="//cdn.ckeditor.com/4.13.1/standard/ckeditor.js"></script>
<script src="{{url('assets/ckfinder')}}/ckfinder.js"></script>

<script>
    CKEDITOR.replace( 'course_short_desc', {
        filebrowserBrowseUrl: '../../../../public/assets/ckfinder/ckfinder.html',
        filebrowserImageBrowseUrl: '../../../../public/assets/ckfinder/ckfinder.html?Type=Images',
        filebrowserFlashBrowseUrl: '../../../../public/assets/ckfinder/ckfinder.html?Type=Flash',
        filebrowserUploadUrl: '../../../../public/assets/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Files',
        filebrowserImageUploadUrl: '../../../../public/assets/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Images',
        filebrowserFlashUploadUrl: '../../../../public/assets/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Flash'
    } );
    CKEDITOR.replace( 'course_long_desc', {
        filebrowserBrowseUrl: '../../../../public/assets/ckfinder/ckfinder.html',
        filebrowserImageBrowseUrl: '../../../../public/assets/ckfinder/ckfinder.html?Type=Images',
        filebrowserFlashBrowseUrl: '../../../../public/assets/ckfinder/ckfinder.html?Type=Flash',
        filebrowserUploadUrl: '../../../../public/assets/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Files',
        filebrowserImageUploadUrl: '../../../../public/assets/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Images',
        filebrowserFlashUploadUrl: '../../../../public/assets/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Flash'
    } );
    CKEDITOR.replace( 'prerequisite', {
        filebrowserBrowseUrl: '../../../../public/assets/ckfinder/ckfinder.html',
        filebrowserImageBrowseUrl: '../../../../public/assets/ckfinder/ckfinder.html?Type=Images',
        filebrowserFlashBrowseUrl: '../../../../public/assets/ckfinder/ckfinder.html?Type=Flash',
        filebrowserUploadUrl: '../../../../public/assets/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Files',
        filebrowserImageUploadUrl: '../../../../public/assets/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Images',
        filebrowserFlashUploadUrl: '../../../../public/assets/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Flash'
    } );

</script>
@endpush
