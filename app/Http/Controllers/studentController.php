<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Validator;

class studentController extends Controller
{
    public function index()
    {
        $students = Student::all();
        return view('students.index', compact('students'));
    }

    public function create()
    {
        return view('students.create');
    }

    public function store(Request $request)
    {
        Student::create($request->all());
        return redirect()->route('students.index')->with('success', 'Estudiante registrado.');
    }

    public function edit($id)
    {
        $student = Student::findOrFail($id);
        return view('students.edit', compact('student'));
    }

    public function destroy($id)
    {
        $student = Student::findOrFail($id);
        $student->delete();

        return redirect()->route('students.index')->with('success', 'Estudiante eliminado correctamente.');
    }

    public function update(Request $request, $id)
    {
        $student = Student::findOrFail($id);
        $student->update($request->all());

        return redirect()->route('students.index')->with('success', 'Estudiante actualizado correctamente.');
    }

}


    /*public function store(Request $request){
        $validator = validator::make($request->all(), [
            'name' => 'required',
            'email' => 'required|email',
            'phone' => 'required',
            'address' => 'required'
        ]);

        if ($validator->fails()){
           $data = ['message' => 'Error en la validación', 'status' => 422, 
           'error' => $validator->errors()];
            return response()->json($data, 400);
        }

        $student = Student::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address
        ]);

        if(!$student){
           $data = ['message' => 'Error al crear el estudiante', 
           'status' => 500];
            return response()->json($data, 500);
        }
        return response()->json($student, 201);
    }

    public function show($id){

        $student = Student::find($id);

        if(!$student){
            $data = ['message' => 'Estudiante no encontrado', 'status' => 404];
            return response()->json($data, 404);
         }

        $data = [
            'student' => $student,
            'status' => 200
        ];

    return response()->json($data, 200);
}

    public function destroy($id){
        $student = Student::find($id);

        if(!$student){
            $data = ['message' => 'Estudiante no encontrado', 'status' => 404];
            return response()->json($data, 404);
        }

        $student->delete();

        $data = ['message' => 'Estudiante eliminado', 'status' => 200];
        return response()->json($data, 200);
    }

    public function update(Request $request, $id){

        $student = Student::find($id);

        if(!$student){

            return response()->json(['message' => 'Estudiante no encontrado', 
            'status' => 404
            ], 404);
        }

        $validator = validator::make($request->all(), [
            'name' => 'required',
            'email' => 'required|email' . $id,
            'phone' => 'required',
            'address' => 'required'
        ]);

        if ($validator->fails()){
            $data = [
                'message' => 'Error en la validación',
                'error' => $validator->errors(),
                'status' => 422
                
            ];
            return response()->json($data, 422);
        }

        $student->update($request->only(['name', 'email', 'phone', 'address']));


        return response()->json([
            'message' => 'Estudiante actualizado',
            'student' => $student,
            'status' => 200
        ], 200);
    }
}*/
