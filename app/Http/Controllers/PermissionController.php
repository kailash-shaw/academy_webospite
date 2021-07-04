<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;

use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Validator;
use DB;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if ($request->ajax() && $request->input('ajaxData') == 1) {
            $data = DB::table('permissions')
                ->select(['id', 'name']);
            $order = $request->input('order');

            if (is_null($order)) {
                $data->orderByRaw('case when name is null then 1 else 0 end, name asc');
            }

            //->get()->toArray();
            // dd($data);
            //                $data->orderBy('banners.id', 'desc');

            return DataTables::of($data)
                /*:- add new column -:*/

                ->addColumn('action', function ($data) {
                    $action_buttion = '<div class="text-nowrap btn-action text-center"><a data-toggle="tooltip" data-placement="top"
                            title="Edit" href="' . route('admin.permission.edit', encodeC($data->id)) . '" class="btn btn-xs btn-default text-primary"><i class="fa fa-edit "></i></a> '
                        . ' <a data-toggle="tooltip" data-placement="top"
                            title="Delete" data-href="' . route('admin.permission.destroy', encodeC($data->id)) . '" class="btn btn-xs btn-default text-danger" href="javascript:;" onclick="destroyCategory(this)" ><i class="fa fa-trash "></i></a></div>';

                    return $action_buttion;
                })

                ->rawColumns(['action'])

                ->addIndexColumn()
                ->make(true);
        }

        return view('admin.acl.permission.list');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {

        $data['roleList'] = [];
        $roles = Role::select('id', 'name')->orderBy('name')->get();
        if (count($roles) > 0) {
            $data['roleList'] = $roles->pluck('name', 'id')->toArray();
        }

        return view('admin.acl.permission.permission', $data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // dd($request->all());
        # validation
        $this->customValidation($request);
        $data = $request->except('_token', 'roleList');
        $data['guard_name'] = 'web';

        $permission = Permission::create($data);
        $request->session()->flash('notify', [
            'title' => 'Data created successfully.',
            'message' => '',
            'type' => 'info'
        ]);
        if ($request->has('roleList')) {

            $permission->syncRoles($request->input('roleList'));
        }

        return redirect()->route('admin.permission.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Category  $category
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Category  $category
     * @return \Illuminate\Http\Response
     */
    public function edit(Request $request, $id)
    {

        $id = decodeC($id);

        $data = [];
        $permission = Permission::findOrFail($id);



        /***:-all role list-:***/
        $data['roleList'] = [];
        $roles = Role::select('id', 'name')->orderBy('name')->get();
        if (count($roles) > 0) {
            $data['roleList'] = $roles->pluck('name', 'id')->toArray();
        }
        $data['permission'] = $permission;


        /***:-assigned role list-:***/
        $assingRole = [];
        $roleAssignedList = DB::table('role_has_permissions')->where('permission_id', $permission->id)
            ->select('role_id')->get();
        if (count($roleAssignedList) > 0) {
            $assingRole = $roleAssignedList->pluck('role_id')->toArray();
        }

        $data['assingRole'] = $assingRole;



        return view('admin.acl.permission.permission', $data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Category  $category
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {

        // dd($request->all());
        $id = decodeC($id);

        #validation
        $this->customValidation($request, $id);
        $form_inputs = $request->except('_token', '_method', 'roleList');



        $permission = Permission::find($id);
        $permission->name = $request->input('name');
        $permission->save();

        if ($request->has('roleList')) {
            $permission->syncRoles($request->input('roleList'));
        }


        $request->session()->flash('notify', [
            'title' => 'Data updated successfully.',
            'message' => '',
            'type' => 'success'
        ]);
        return redirect()->route('admin.permission.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Category  $category
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, $id)
    {
        $id = decodeC($id);

        $delete_data = Permission::findOrFail($id);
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


    public function customValidation($request, $id = null)
    {

        $rules = [
            'name' => 'required'
        ];
        $message = [
            'name.required' => 'Please enter the user permission name.'
        ];

        Validator::make($request->all(), $rules, $message)->validate();
    }
}
