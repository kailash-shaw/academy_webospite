<?php

namespace App\Http\Controllers;

use App\CourseCategory;
use App\CourseDetail;
use App\CourseType;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Validator;
use DB;


class CourseDetailController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if ($request->ajax() && $request->input('ajaxData') == 1) {
            $data = DB::table('course_details')
                ->join('course_categories', 'course_categories.id', '=', 'course_details.cat_id')
                ->join('course_types', 'course_types.id', '=', 'course_details.type_id')
                ->select(
                    'course_details.id',
                    'course_details.course_name',
                    'course_details.course_grade',
                    'course_details.course_duration',
                    'course_details.course_price',

                    'course_types.type_name',
                    'course_categories.category_name'
                );
            $order = $request->input('order');

            if (is_null($order)) {
                $data->orderByRaw('case when course_name is null then 1 else 0 end, course_name asc');
            }

            //->get()->toArray();
            // dd($data);
            //                $data->orderBy('banners.id', 'desc');

            return DataTables::of($data)
                /*:- add new column -:*/

                ->addColumn('action', function ($data) {
                    $action_buttion = '<div class="text-nowrap btn-action text-center"><a data-toggle="tooltip" data-placement="top"
                            title="Edit" href="' . route('admin.course-detail.edit', encodeC($data->id)) . '" class="btn btn-xs btn-default text-primary"><i class="fa fa-edit "></i></a> '
                        . ' <a data-toggle="tooltip" data-placement="top"
                            title="Delete" data-href="' . route('admin.course-detail.destroy', encodeC($data->id)) . '" class="btn btn-xs btn-default text-danger" href="javascript:;" onclick="destroyCategory(this)" ><i class="fa fa-trash "></i></a></div>';

                    return $action_buttion;
                })

                ->rawColumns(['action'])

                ->addIndexColumn()
                ->make(true);
        }

        return view('admin.course.course_detail.list');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {

        $data = [];



        $data['courseCategory'] = [];
        $course_category = CourseCategory::select('id', 'category_name')->orderBy('category_name')->get();
        if (count($course_category) > 0) {
            $data['courseCategory'] = $course_category->pluck('category_name', 'id')->toArray();
        }
        $data['courseType'] = [];
        $course_type = CourseType::select('id', 'type_name')->orderBy('type_name')->get();
        if (count($course_type) > 0) {
            $data['courseType'] = $course_type->pluck('type_name', 'id')->toArray();
        }


        return view('admin.course.course_detail.course_detail', $data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

        # validation
        $this->customValidation($request);
        $data = $request->except('_token', 'course_image');
        $data['course_video'] = htmlentities($data['course_video']);
        $data['prerequisite'] = htmlentities($data['prerequisite']);
        $data['course_short_desc'] = htmlentities($data['course_short_desc']);
        $data['course_long_desc'] = htmlentities($data['course_long_desc']);


        $course_image = null;
        if ($request->hasFile('course_image')) {
            $files = $request->file('course_image');
            $course_image = uploadMultiImages($files, 'course_image', null, ['thumb' => [100, null]]);
        }

        $data['course_image'] = $course_image;




        CourseDetail::create($data);

        $request->session()->flash('notify', [
            'title' => 'Data created successfully.',
            'message' => '',
            'type' => 'info'
        ]);
        return redirect()->route('admin.course-detail.index');
    }

    public function customValidation($request, $id = null)
    {

        $rules = [
            'course_name' => 'required',
            'cat_id' => 'required',
            'type_id' => 'required',
            'course_image' => 'mimes:jpeg,jpg,png|max:2048|dimensions:min_width=100,min_height=100'
        ];
        $message = [
            'course_name.required' => 'Please enter the course name.',
            'cat_id.required' => 'Please select the course category.',
            'type_id.required' => 'Please select the course type.',
        ];

        Validator::make($request->all(), $rules, $message)->validate();
    }


    /**
     * Display the specified resource.
     *
     * @param  \App\CourseDetail  $courseDetail
     * @return \Illuminate\Http\Response
     */
    public function show(CourseDetail $courseDetail)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\CourseDetail  $courseDetail
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $id = decodeC($id);
        $course = CourseDetail::findOrFail($id);

        $data = [];
        if ($course->course_short_desc) {
            $course->course_short_desc = html_entity_decode($course->course_short_desc);
        }
        if ($course->course_video) {
            $course->course_video = html_entity_decode($course->course_video);
        }
        if ($course->course_long_desc) {
            $course->course_long_desc = html_entity_decode($course->course_long_desc);
        }
        if ($course->prerequisite) {
            $course->prerequisite = html_entity_decode($course->prerequisite);
        }


        $data['courseCategory'] = [];
        $course_category = CourseCategory::select('id', 'category_name')->orderBy('category_name')->get();
        if (count($course_category) > 0) {
            $data['courseCategory'] = $course_category->pluck('category_name', 'id')->toArray();
        }

        $data['courseType'] = [];
        $course_type = CourseType::select('id', 'type_name')->orderBy('type_name')->get();
        if (count($course_type) > 0) {
            $data['courseType'] = $course_type->pluck('type_name', 'id')->toArray();
        }

        $data['courseData'] = $course;

        return view('admin.course.course_detail.course_detail', $data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\CourseDetail  $courseDetail
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {

        $id = decodeC($id);

        $course = CourseDetail::findOrFail($id);

        $this->customValidation($request);
        $data = $request->except('_token', '_method', 'course_image');


        $data['course_video'] = htmlentities($data['course_video']);
        $data['prerequisite'] = htmlentities($data['prerequisite']);
        $data['course_short_desc'] = htmlentities($data['course_short_desc']);
        $data['course_long_desc'] = htmlentities($data['course_long_desc']);



        if ($request->hasFile('course_image')) {
            $files = $request->file('course_image');
            $img_name = uploadMultiImages($files, 'course_image', $course->course_image, ['thumb' => [100, null]]);
            $course->course_image = $img_name;
        }

        $course->update($data);

        $request->session()->flash('notify', [
            'title' => 'Data updated successfully.',
            'message' => '',
            'type' => 'success'
        ]);
        return redirect()->route('admin.course-detail.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\CourseDetail  $courseDetail
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, $id)
    {

        //dd($request->all(), $id);

        $id = decodeC($id);

        $delete_data = CourseDetail::findOrFail($id);

        #delete existing file

        deleteImage('course_image', $delete_data->course_image,  ['original', 'thumb']);

        $delete_data->delete();

        $request->session()->flash('notify', [
            'title' => 'Data deleted successfully.',
            'message' => '',
            'type' => 'success'
        ]);

        return response()->json([
            'status' => 1,
            'title' => 'Data deleted successfully.',
            'message' => '',
            'type' => 'success'
        ]);
    }
}
