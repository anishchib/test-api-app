<?php

namespace App\Http\Controllers;

use App\Models\Students;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class StudentController extends Controller
{
    //index method to return all students
    public function index(){
        $students = Students::all();
        if($students->isEmpty()){
            $data = [
                'status' => 404,
                'message' => 'No students found'
            ];

           // return response()->json($data, $data['status']);
        }

        $data = [
            'status' => 200,
            'students' => $students,
            'message' => 'Students data retrieved successfully',
        ];

        return response()->json($data, $data['status']);
    }


    //store method to create a new student
    public function store(Request $request){   
        $validateData = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'course' => 'required|string|max:255',
            'address' => 'nullable|string',
            'email' => 'required|email|unique:students,email',
            'phone' => 'nullable|string|max:20',
        ], [
            'name.required' => 'Name is required',
            'course.required' => 'Course is required',
            'email.required' => 'Email is required',
            'email.email' => 'Email must be a valid email address',
            'email.unique' => 'Email already exists',
        ]);
        if($validateData->fails()){
            $data = [
                'status' => 422,
                'message' => 'Validation error',
                'errors' => $validateData->errors(),
            ];

            return response()->json($data, 422);
        }
        try{
            $student = Students::create($request->all());
            $data = [
                'status' => 201,
                'message' => 'Student created successfully',
                'student' => $student,
            ];

           return response()->json($data, 201);
        } catch (\Exception $e) {
            $data = [
                'status' => 500,
                'message' => 'An error occurred while creating the student',
            ];

            return response()->json($data, $data['status']);

        }
       // return response()->json($data, $data['status']);
    } 



    //show method to return a single student by id
    public function show($id){
        $student = Students::find($id);
        if($student){
            $data = [
                'status' => 200,
                'student' => $student,
                'message' => 'Student data retrieved successfully',
            ];
        } else {
            $data = [
                'status' => 404,
                'message' => 'Student not found',
            ];
        }

        return response()->json($data, $data['status']);
    }

public function edit($id){
        $student = Students::find($id);
        if($student){
            $data = [
                'status' => 200,
                'student' => $student,
                'message' => 'Student data retrieved successfully',
            ];
        } else {
            $data = [
                'status' => 404,
                'message' => 'Student not found',
            ];
        }

        return response()->json($data, $data['status']);
    }

    //update method to update a student by id
    public function update(Request $request, $id){
        $student = Students::find($id);
        if(!$student){
            $data = [
                'status' => 404,
                'message' => 'Student not found',
            ];

            return response()->json($data, $data['status']);
        }
            try{
               

               $student->update($request->all());
                $data = [
                    'status' => 200,
                    'message' => 'Student updated successfully',
                    'student' => $student,
                ];

                return response()->json($data, $data['status']);
            } catch (\Exception $e) {
                $data = [
                    'status' => 500,
                    'message' => 'An error occurred while updating the student',
                ];

                return response()->json($data, $data['status']);
            }
        }
}