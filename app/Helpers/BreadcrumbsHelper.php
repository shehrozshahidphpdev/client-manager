<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Route;

class BreadcrumbsHelper
{
    public static function generate()
    {
        $currentRoute = Route::currentRouteName();
        $breadcrumbs = [];

        switch ($currentRoute) {
            case 'dashboard':
                $breadcrumbs[] = [
                    'title' => 'Home',
                    'url' => route('dashboard')
                ];
                break;

            case 'users.index':
                $breadcrumbs[] = [
                    'title' => 'Home',
                    'url' => route('dashboard')
                ];
                $breadcrumbs[] = [
                    'title' => 'Users',
                    'url' => route('users.index')
                ];
                break;

            case 'users.create':
                $breadcrumbs[] = [
                    'title' => 'Home',
                    'url' => route('dashboard')
                ];
                $breadcrumbs[] = [
                    'title' => 'Users',
                    'url' => route('users.index')
                ];
                $breadcrumbs[] = [
                    'title' => 'Create User',
                    'url' => route('users.create')
                ];
                break;

            case 'users.edit':
                $userId = request()->route('user');
                $breadcrumbs[] = [
                    'title' => 'Home',
                    'url' => route('dashboard')
                ];
                $breadcrumbs[] = [
                    'title' => 'Users',
                    'url' => route('users.index')
                ];
                $breadcrumbs[] = [
                    'title' => 'Edit User',
                    'url' => route('users.edit', $userId)
                ];
                break;

            case 'permissions.index':
                $breadcrumbs[] = [
                    'title' => 'Home',
                    'url' => route('dashboard')
                ];
                $breadcrumbs[] = [
                    'title' => 'Permissions',
                    'url' => route('permissions.index')
                ];
                break;

            case 'permissions.create':
                $breadcrumbs[] = [
                    'title' => 'Home',
                    'url' => route('dashboard')
                ];
                $breadcrumbs[] = [
                    'title' => 'Permissions',
                    'url' => route('permissions.index')
                ];
                $breadcrumbs[] = [
                    'title' => 'Create Permission',
                    'url' => route('permissions.create')
                ];
                break;

            case 'permissions.edit':
                $permissionId = request()->route('permission');
                $breadcrumbs[] = [
                    'title' => 'Home',
                    'url' => route('dashboard')
                ];
                $breadcrumbs[] = [
                    'title' => 'Permissions',
                    'url' => route('permissions.index')
                ];
                $breadcrumbs[] = [
                    'title' => 'Edit Permission',
                    'url' => route('permissions.edit', $permissionId)
                ];
                break;

            case 'roles.index':
                $breadcrumbs[] = [
                    'title' => 'Home',
                    'url' => route('dashboard'),
                ];
                $breadcrumbs[] = [
                    'title' => 'Roles',
                    'url' => route('roles.index'),
                ];
                break;

            case 'roles.create':
                $breadcrumbs[] = [
                    'title' => 'Home',
                    'url' => route('dashboard'),
                ];
                $breadcrumbs[] = [
                    'title' => 'Roles',
                    'url' => route('roles.index'),
                ];
                $breadcrumbs[] = [
                    'title' => 'Create Role',
                    'url' => route('roles.create'),
                ];
                break;
            case 'roles.edit':
                $id = request()->route('role');
                $breadcrumbs[] = [
                    'title' => 'Home',
                    'url' => route('dashboard'),
                ];
                $breadcrumbs[] = [
                    'title' => 'Roles',
                    'url' => route('roles.index'),
                ];
                $breadcrumbs[] = [
                    'title' => 'Edit Role',
                    'url' => route('roles.edit', $id),
                ];
                break;
            case 'clients.index':
                $breadcrumbs[] = [
                    'title' => 'Home',
                    'url' => route('dashboard'),
                ];
                $breadcrumbs[] = [
                    'title' => 'Clients',
                    'url' => route('clients.index'),
                ];
                break;
            case 'clients.create':
                $breadcrumbs[] = [
                    'title' => 'Home',
                    'url' => route('dashboard'),
                ];
                $breadcrumbs[] = [
                    'title' => 'Clients',
                    'url' => route('clients.index'),
                ];
                $breadcrumbs[] = [
                    'title' => 'Create Clients',
                    'url' => route('clients.create'),
                ];
                break;
            case 'clients.edit':
                $clientId = request()->route('client');
                $breadcrumbs[] = [
                    'title' => 'Home',
                    'url' => route('dashboard')
                ];
                $breadcrumbs[] = [
                    'title' => 'Clients',
                    'url' => route('clients.index')
                ];
                $breadcrumbs[] = [
                    'title' => 'Edit Client',
                    'url' => route('clients.edit', $clientId)
                ];
                break;
        }


        return $breadcrumbs;
    }
}