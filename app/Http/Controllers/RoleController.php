<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;

use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Validator;
use DB;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if ($request->ajax() && $request->input('ajaxData') == 1) {
            $data = DB::table('roles')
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
                            title="Edit" href="' . route('admin.role.edit', encodeC($data->id)) . '" class="btn btn-xs btn-default text-primary"><i class="fa fa-edit "></i></a> '
                        . ' <a data-toggle="tooltip" data-placement="top"
                            title="Delete" data-href="' . route('admin.role.destroy', encodeC($data->id)) . '" class="btn btn-xs btn-default text-danger" href="javascript:;" onclick="destroyCategory(this)" ><i class="fa fa-trash "></i></a></div>';

                    return $action_buttion;
                })

                ->rawColumns(['action'])

                ->addIndexColumn()
                ->make(true);
        }

        return view('admin.acl.role.list');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {

        $data['permissionList'] = [];
        $permission = Permission::select('id', 'name')->orderBy('name')->get();
        if (count($permission) > 0) {
            $data['permissionList'] = $permission->pluck('name', 'id')->toArray();
        }
        // dd($data);
        return view('admin.acl.role.role', $data);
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
        $data = $request->except('_token');
        $data['guard_name'] = 'web';

        $role = Role::create($data);
        $request->session()->flash('notify', [
            'title' => 'Data created successfully.',
            'message' => '',
            'type' => 'info'
        ]);
        if ($request->has('permissionList')) {

            $role->syncPermissions($request->input('permissionList'));
        }

        return redirect()->route('admin.role.index');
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
        $role = Role::findOrFail($id);

        $assingPerm = [];
        $permissionsList = DB::table('role_has_permissions')->where('role_id', $role->id)
            ->select('permission_id')->get();
        // dd($permissionsList, $role->id);
        if (count($permissionsList) > 0) {
            $assingPerm = $permissionsList->pluck('permission_id')->toArray();
        }

        $data['assingPerm'] = $assingPerm;

        $data['permissionList'] = [];
        $permission = Permission::select('id', 'name')->orderBy('name')->get();
        if (count($permission) > 0) {
            $data['permissionList'] = $permission->pluck('name', 'id')->toArray();
        }
        $data['role'] = $role;


        return view('admin.acl.role.role', $data);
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
        $form_inputs = $request->except('_token', '_method', 'permissionList');



        $role = Role::find($id);
        $role->name = $request->input('name');
        $role->save();

        if ($request->has('permissionList')) {
            // dd($role);
            $role->syncPermissions($request->input('permissionList'));
        }


        $request->session()->flash('notify', [
            'title' => 'Data updated successfully.',
            'message' => '',
            'type' => 'success'
        ]);
        return redirect()->route('admin.role.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Category  $category
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, $id)
    {

        //dd($request->all(), $id);

        $id = decodeC($id);

        $delete_data = Role::findOrFail($id);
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
            'name.required' => 'Please enter the user role name.'
        ];

        Validator::make($request->all(), $rules, $message)->validate();
    }
}
