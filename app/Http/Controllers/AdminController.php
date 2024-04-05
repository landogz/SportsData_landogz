<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\nbamins;

class AdminController extends Controller
{
      public function index(){
        return view('pages.admin');
    }

    public function fetchAll() {
        $employee = nbamins::all();
        $output = '';
        if ($employee->count() > 0) {
            $output .= '<table class="table w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400"> 
              <tr>
                <th>ID</th>
                <th>team_id</th>
                <th>category</th>
                <th>mrt</th>
                <th>one_loss</th>
                <th>two_loss</th>
                <th>type</th>
                <th>the_category</th>
                <th>line</th>
                <th>avg_line</th>
                <th>avg_ldiff</th>
                <th>ytd</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>';
            foreach ($employee as $rs) {
                $output .= '<tr>
                <td>' . $rs->id . '</td>
                <td>' . $rs->team_id . '</td>
                <td>' . $rs->category . '</td>
                <td>' . $rs->mrt . '</td>
                <td>' . $rs->one_loss . '</td>
                <td>' . $rs->two_loss . '</td>
                <td>' . $rs->type . '</td>
                <td>' . $rs->the_category . '</td>
                <td>' . $rs->line . '</td>
                <td>' . $rs->avg_line . '</td>
                <td>' . $rs->avg_ldiff . '</td>
                <td>' . $rs->ytd . '</td>
                <td>
                  <a href="#" id="' . $rs->id . '" class="text-success mx-1 editIcon" data-bs-toggle="modal" data-bs-target="#editEmployeeModal"><i class="bi-pencil-square h4"></i></a>
                  <a href="#" id="' . $rs->id . '" class="text-danger mx-1 deleteIcon"><i class="bi-trash h4"></i></a>
                </td>
              </tr>';
            }
            $output .= '</tbody></table>';
            echo $output;
        } else {
            echo '<h1 class="text-center text-secondary my-5">No record in the database!</h1>';
        }
    }
 
    // insert a new employee ajax request
    public function store(Request $request) {
        $file = $request->file('avatar');
        $fileName = time() . '.' . $file->getClientOriginalExtension();
        $file->storeAs('public/images', $fileName); //php artisan storage:link
 
        $empData = ['first_name' => $request->fname, 'last_name' => $request->lname, 'email' => $request->email, 'avatar' => $fileName];
        Employee::create($empData);
        return response()->json([
            'status' => 200,
        ]);
    }
 
    // edit an employee ajax request
    public function edit(Request $request) {
        $id = $request->id;
        $emp = Employee::find($id);
        return response()->json($emp);
    }
 
    // update an employee ajax request
    public function update(Request $request) {
        $fileName = '';
        $emp = Employee::find($request->emp_id);
        if ($request->hasFile('avatar')) {
            $file = $request->file('avatar');
            $fileName = time() . '.' . $file->getClientOriginalExtension();
            $file->storeAs('public/images', $fileName);
            if ($emp->avatar) {
                Storage::delete('public/images/' . $emp->avatar);
            }
        } else {
            $fileName = $request->emp_avatar;
        }
 
        $empData = ['first_name' => $request->fname, 'last_name' => $request->lname, 'email' => $request->email, 'avatar' => $fileName];
 
        $emp->update($empData);
        return response()->json([
            'status' => 200,
        ]);
    }
 
    // delete an employee ajax request
    public function delete(Request $request) {
        $id = $request->id;
        $emp = Employee::find($id);
        if (Storage::delete('public/images/' . $emp->avatar)) {
            Employee::destroy($id);
        }
    }
}
