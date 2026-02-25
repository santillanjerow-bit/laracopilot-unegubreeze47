<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ManagerController;
use App\Http\Controllers\UserController;

// Public
Route::get('/', function () { return view('welcome'); });

// Auth Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('auth.login');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('auth.register');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Admin Dashboard & Management
Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
Route::get('/admin/users', [AdminController::class, 'users'])->name('admin.users');
Route::get('/admin/users/{id}/edit', [AdminController::class, 'editUser'])->name('admin.users.edit');
Route::put('/admin/users/{id}', [AdminController::class, 'updateUser'])->name('admin.users.update');
Route::delete('/admin/users/{id}', [AdminController::class, 'destroyUser'])->name('admin.users.destroy');
Route::get('/admin/teams', [AdminController::class, 'teams'])->name('admin.teams');
Route::get('/admin/teams/create', [AdminController::class, 'createTeam'])->name('admin.teams.create');
Route::post('/admin/teams', [AdminController::class, 'storeTeam'])->name('admin.teams.store');
Route::get('/admin/teams/{id}/edit', [AdminController::class, 'editTeam'])->name('admin.teams.edit');
Route::put('/admin/teams/{id}', [AdminController::class, 'updateTeam'])->name('admin.teams.update');
Route::delete('/admin/teams/{id}', [AdminController::class, 'destroyTeam'])->name('admin.teams.destroy');
Route::get('/admin/projects', [AdminController::class, 'projects'])->name('admin.projects');
Route::get('/admin/tasks', [AdminController::class, 'tasks'])->name('admin.tasks');

// Manager Dashboard & Management
Route::get('/manager/dashboard', [ManagerController::class, 'dashboard'])->name('manager.dashboard');
Route::get('/manager/projects', [ManagerController::class, 'projects'])->name('manager.projects');
Route::get('/manager/projects/create', [ManagerController::class, 'createProject'])->name('manager.projects.create');
Route::post('/manager/projects', [ManagerController::class, 'storeProject'])->name('manager.projects.store');
Route::get('/manager/projects/{id}/edit', [ManagerController::class, 'editProject'])->name('manager.projects.edit');
Route::put('/manager/projects/{id}', [ManagerController::class, 'updateProject'])->name('manager.projects.update');
Route::delete('/manager/projects/{id}', [ManagerController::class, 'destroyProject'])->name('manager.projects.destroy');
Route::get('/manager/tasks', [ManagerController::class, 'tasks'])->name('manager.tasks');
Route::get('/manager/tasks/create', [ManagerController::class, 'createTask'])->name('manager.tasks.create');
Route::post('/manager/tasks', [ManagerController::class, 'storeTask'])->name('manager.tasks.store');
Route::get('/manager/tasks/{id}/edit', [ManagerController::class, 'editTask'])->name('manager.tasks.edit');
Route::put('/manager/tasks/{id}', [ManagerController::class, 'updateTask'])->name('manager.tasks.update');
Route::delete('/manager/tasks/{id}', [ManagerController::class, 'destroyTask'])->name('manager.tasks.destroy');
Route::get('/manager/team-members', [ManagerController::class, 'teamMembers'])->name('manager.team-members');

// User Dashboard
Route::get('/user/dashboard', [UserController::class, 'dashboard'])->name('user.dashboard');
Route::get('/user/my-tasks', [UserController::class, 'myTasks'])->name('user.tasks');
Route::put('/user/tasks/{id}/status', [UserController::class, 'updateTaskStatus'])->name('user.tasks.status');
Route::get('/user/my-projects', [UserController::class, 'myProjects'])->name('user.projects');
Route::get('/user/profile', [UserController::class, 'profile'])->name('user.profile');
Route::put('/user/profile', [UserController::class, 'updateProfile'])->name('user.profile.update');