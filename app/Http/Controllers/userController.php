<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class userController extends Controller
{
    public function index(){
        $users = User::all();
        
        // if(!$users) {
        //     return response()->json(['message' => 'No users found'], 200);
        // }

        return response()->json($users,200);
    }

    public function store(Request $request){
        

        
        // Verificar si ya existe al menos un admin
        $adminExists = User::where('role', 'admin')->exists();
        
        // Si ya existe un admin, verificar que el usuario actual sea admin
        if ($adminExists) {
            if (!Auth::check() || Auth::user()->role !== 'admin') {
                return response()->json([
                    'message' => 'Unauthorized. Only admins can create users.',
                    'status' => 403
                ], 403);
            }
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'role' => 'required|string|in:admin,user,mechanic',
        ]);

        if ($validator->fails()) {
           $data = [
                'message' => 'Validation failed',
                'status' => 400,
                'errors' => $validator->errors()
           ];
              return response()->json($data, 400);
        }
        
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role' => $request->role,
        ]);

        if(!$user) {
            return response()->json(['message' => 'User creation failed'], 500);
        }

        $message = $adminExists ? 'User created successfully' : 'First admin created successfully';
        
        return response()->json([
            'message' => $message,
            'user' => $user,
            'is_first_admin' => !$adminExists
        ], 201);
    }

    /**
     * Método específico para crear el primer admin del sistema
     * Solo funciona si no existe ningún admin
     */
    public function createFirstAdmin(Request $request){
        
        // Obtener datos del request (maneja automáticamente JSON)
        $data = $request->json()->all() ?: $request->all();
        
        // Verificar que no existe ningún admin
        if (User::where('role', 'admin')->exists()) {
            return response()->json([
                'message' => 'Admin already exists. Use regular user creation endpoint.',
                'status' => 409
            ], 409);
        }

        $validator = Validator::make($data, [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
        ]);

        if ($validator->fails()) {
           return response()->json([
                'message' => 'Validation failed',
                'status' => 400,
                'errors' => $validator->errors()
           ], 400);
        }
        
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => bcrypt($data['password']),
            'role' => 'admin', // Forzar rol admin
        ]);

        return response()->json([
            'message' => 'First admin created successfully! You can now login and create other users.',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role
            ]
        ], 201);
    }

    /**
     * Verificar si ya existe un admin en el sistema
     */
    public function checkAdminExists(){
        $adminExists = User::where('role', 'admin')->exists();
        
        return response()->json([
            'admin_exists' => $adminExists,
            'message' => $adminExists ? 'Admin already exists' : 'No admin found. You can create the first admin.'
        ], 200);
    }



    
    /**
     * Mostrar un usuario específico
     */
    public function show($id){
        $user = User::find($id);

        if(!$user) {
            return response()->json([
                'message' => 'User not found',
                'status' => 404
            ], 404);
        }

        return response()->json($user, 200);
    }

    /**
     * Actualizar un usuario existente
     */
    public function update(Request $request, $id){
        
        // Verificar que el usuario autenticado sea admin
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return response()->json([
                'message' => 'Unauthorized. Only admins can update users.',
                'status' => 403
            ], 403);
        }

        $user = User::find($id);

        if(!$user) {
            return response()->json([
                'message' => 'User not found',
                'status' => 404
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|string|email|max:255|unique:users,email,' . $id,
            'password' => 'sometimes|required|string|min:8',
            'role' => 'sometimes|required|string|in:admin,user,mechanic',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'status' => 400,
                'errors' => $validator->errors()
            ], 400);
        }

        // Actualizar solo los campos enviados
        $updateData = [];
        
        if($request->has('name')) {
            $updateData['name'] = $request->name;
        }
        
        if($request->has('email')) {
            $updateData['email'] = $request->email;
        }
        
        if($request->has('role')) {
            $updateData['role'] = $request->role;
        }
        
        if($request->has('password')) {
            $updateData['password'] = bcrypt($request->password);
        }

        $user->update($updateData);

        return response()->json([
            'message' => 'User updated successfully',
            'user' => $user
        ], 200);
    }

    /**
     * Eliminar un usuario
     */
    public function destroy($id){
        
        // Verificar que el usuario autenticado sea admin
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return response()->json([
                'message' => 'Unauthorized. Only admins can delete users.',
                'status' => 403
            ], 403);
        }

        $user = User::find($id);

        if(!$user) {
            return response()->json([
                'message' => 'User not found',
                'status' => 404
            ], 404);
        }

        // Evitar que un admin se elimine a sí mismo
        if($user->id === Auth::user()->id) {
            return response()->json([
                'message' => 'Cannot delete your own account.',
                'status' => 400
            ], 400);
        }

        $user->delete();

        return response()->json([
            'message' => 'User deleted successfully'
        ], 200);
    }

    /**
     * Obtener usuarios por rol (para administradores)
     */
    public function getUsersByRole($role){
        
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return response()->json([
                'message' => 'Unauthorized. Only admins can access this endpoint.',
                'status' => 403
            ], 403);
        }

        $validRoles = ['admin', 'user', 'mechanic'];
        
        if(!in_array($role, $validRoles)) {
            return response()->json([
                'message' => 'Invalid role. Valid roles are: admin, user, mechanic',
                'status' => 400
            ], 400);
        }

        $users = User::where('role', $role)->get();

        return response()->json([
            'role' => $role,
            'count' => $users->count(),
            'users' => $users
        ], 200);
    }


}

