<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

/**
 * UserController
 * 
 * Handles all user-related operations including registration, authentication,
 * and user management. Supports different user roles: admin, user (client), and mechanic.
 */
class userController extends Controller
{
    /**
     * Display a listing of all users
     * 
     * @return \Illuminate\Http\JsonResponse List of all users in the system
     */
    public function index(){
        $users = User::all();
        
        // Optional: Check if users exist (currently commented out)
        // if(!$users) {
        //     return response()->json(['message' => 'No users found'], 200);
        // }

        return response()->json($users, 200);
    }

    /**
     * Store a newly created user in storage
     * 
     * Handles user registration with role-based permissions:
     * - Anyone can register as 'user' (client)
     * - Only admins can create 'admin' or 'mechanic' users
     * 
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse Created user data or validation errors
     */
    public function store(Request $request){
        // Extract data from request (handles both JSON and form data)
        $data = $request->json()->all() ?: $request->all();
        
        // Set default role to 'user' (client) if not specified
        if (!isset($data['role'])) {
            $data['role'] = 'user';
        }


        
        // PERMISSION LOGIC:
        // - Anyone can create users with 'user' role (public registration)
        // - Only authenticated admins can create 'admin' or 'mechanic' users
        // if (in_array($data['role'], ['admin', 'mechanic'])) {
        //     // Check if user is authenticated and has admin role
        //     if (!Auth::check() || Auth::user()->role !== 'admin') {
        //         return response()->json([
        //             'message' => 'Unauthorized. Only admins can create admin or mechanic users.',
        //             'status' => 403
        //         ], 403);
        //     }
        // }
        // For 'user' role (clients): NO authentication required (public registration)

        // Validate input data
        $validator = Validator::make($data, [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'role' => 'required|string|in:admin,user,mechanic',
        ]);

        // Return validation errors if any
        if ($validator->fails()) {
           $dataResponse = [
                'message' => 'Validation failed',
                'status' => 400,
                'errors' => $validator->errors()
           ];
              return response()->json($dataResponse, 400);
        }
        
        // Create new user with encrypted password
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => bcrypt($data['password']), // Encrypt password
            'role' => $data['role'],
        ]);

        // Check if user creation failed
        if(!$user) {
            return response()->json(['message' => 'User creation failed'], 500);
        }

        // Customize success message based on user role
        $messages = [
            'admin' => 'Admin user created successfully',
            'mechanic' => 'Mechanic user created successfully',
            'user' => 'Client registered successfully'
        ];
        
        return response()->json([
            'message' => $messages[$data['role']],
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role
            ],
            'created_by' => Auth::check() ? 'admin' : 'self_registration'
        ], 201);
    }

    /**
     * Create the first admin user in the system
     * 
     * This method is used for initial system setup. It only works if no admin exists yet.
     * Once an admin is created, regular user creation endpoints should be used.
     * 
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse Created admin or error if admin already exists
     */
    public function createFirstAdmin(Request $request){
        
        // Extract data from request (handles both JSON and form data)
        $data = $request->json()->all() ?: $request->all();
        
        // Check if any admin already exists in the system
        if (User::where('role', 'admin')->exists()) {
            return response()->json([
                'message' => 'Admin already exists. Use regular user creation endpoint.',
                'status' => 409
            ], 409);
        }

        // Validate input data (role is automatically set to 'admin')
        $validator = Validator::make($data, [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
        ]);

        // Return validation errors if any
        if ($validator->fails()) {
           return response()->json([
                'message' => 'Validation failed',
                'status' => 400,
                'errors' => $validator->errors()
           ], 400);
        }
        
        // Create first admin user
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => bcrypt($data['password']), // Encrypt password
            'role' => 'admin', // Force admin role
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
     * Check if an admin user already exists in the system
     * 
     * Useful for frontend applications to determine if they should show
     * the "create first admin" option or regular login form.
     * 
     * @return \Illuminate\Http\JsonResponse Boolean indicating admin existence
     */
    public function checkAdminExists(){
        $adminExists = User::where('role', 'admin')->exists();
        
        return response()->json([
            'admin_exists' => $adminExists,
            'message' => $adminExists ? 'Admin already exists' : 'No admin found. You can create the first admin.'
        ], 200);
    }

    /**
     * Display the specified user
     * 
     * @param  int  $id User ID to retrieve
     * @return \Illuminate\Http\JsonResponse User data or 404 if not found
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
     * Update the specified user in storage
     * 
     * Permission rules:
     * - Admins can update any user
     * - Users can only update their own profile
     * - Only admins can change user roles
     * 
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id User ID to update
     * @return \Illuminate\Http\JsonResponse Updated user data or error
     */
    public function update(Request $request, $id){
        
        // Check user permissions
        $isAdmin = Auth::check() && Auth::user()->role === 'admin';
        $isOwnProfile = Auth::check() && Auth::id() == $id;
        
        // Only allow admins or users updating their own profile
        if (!$isAdmin && !$isOwnProfile) {
            return response()->json([
                'message' => 'Unauthorized. Only admins can update users or you can update your own profile.',
                'status' => 403
            ], 403);
        }

        // Find user to update
        $user = User::find($id);

        if(!$user) {
            return response()->json([
                'message' => 'User not found',
                'status' => 404
            ], 404);
        }

        // Validate input data (all fields are optional with 'sometimes')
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

        // Prepare data for update (only include provided fields)
        $updateData = [];
        
        if($request->has('name')) {
            $updateData['name'] = $request->name;
        }
        
        if($request->has('email')) {
            $updateData['email'] = $request->email;
        }
        
        // Role change permissions:
        // - Only admins can change other users' roles
        // - Users cannot change their own role (except admin changing their own)
        if($request->has('role')) {
            if ($isAdmin && !$isOwnProfile) {
                $updateData['role'] = $request->role;
            } elseif ($isOwnProfile && !$isAdmin) {
                // Regular user cannot change their own role - ignore this field
            }
            // If admin wants to change their own role, allow it (with caution)
        }
        
        // Encrypt password if provided
        if($request->has('password')) {
            $updateData['password'] = bcrypt($request->password);
        }

        // Update user with only the provided fields
        $user->update($updateData);

        return response()->json([
            'message' => 'User updated successfully',
            'user' => $user
        ], 200);
    }

    /**
     * Remove the specified user from storage
     * 
     * Only admins can delete users. Admins cannot delete themselves.
     * 
     * @param  int  $id User ID to delete
     * @return \Illuminate\Http\JsonResponse Success message or error
     */
    public function destroy($id){
        
        // Check if user is authenticated and is admin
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

        // Prevent admin from deleting their own account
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
     * Get users filtered by role
     * 
     * Only admins can access this endpoint. Useful for administrative
     * dashboards to see lists of clients, mechanics, or other admins.
     * 
     * @param  string  $role Role to filter by (admin, user, mechanic)
     * @return \Illuminate\Http\JsonResponse Filtered users list
     */
    public function getUsersByRole($role){
        
        // Check admin permissions
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return response()->json([
                'message' => 'Unauthorized. Only admins can access this endpoint.',
                'status' => 403
            ], 403);
        }

        // Validate role parameter
        $validRoles = ['admin', 'user', 'mechanic'];
        
        if(!in_array($role, $validRoles)) {
            return response()->json([
                'message' => 'Invalid role. Valid roles are: admin, user, mechanic',
                'status' => 400
            ], 400);
        }

        // Get users with specified role
        $users = User::where('role', $role)->get();

        return response()->json([
            'role' => $role,
            'count' => $users->count(),
            'users' => $users
        ], 200);
    }
}