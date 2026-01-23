<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use App\Models\Menu;
use App\Models\MenuItem;
use App\Models\OrderStatus;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        Role::factory()->create([
            'name' => 'Super Admin',
            'slug' => 'super-admin',
            'permissions' => ['*'],
        ]);

        Role::factory()->create([
            'name' => 'Admin',
            'slug' => 'admin',
            'permissions' => [
                'password.*',
                'profile.*',
                'user.*',
                'role.*',
                'verify.*',
                'auth.*',
                'menu.*',
            ],
        ]);

        Role::factory()->create([
            'name' => 'User',
            'slug' => 'user',
            'permissions' => [
                'password.*',
                'profile.*',
                'verify.*',
                'auth.*',
                'menu.user',
            ],
            'default' => true,
        ]);



        /**
         * Create default main menu
         */
        $mainMenu = Menu::factory()->create([
            'name' => 'Main menu',
            'location' => 'main',
            'description' => 'The main navigation menu for the site.',
            'locked' => false,
        ]);

        MenuItem::factory()->createMany([
            [
                'menu_id' => $mainMenu->id,
                'parent_id' => null,
                'page_id' => null,
                'title' => 'Home',
                'url' => '/',
                'order' => 1,
                'visibility' => 'all',
                'admin_only' => false,
            ],
            [
                'menu_id' => $mainMenu->id,
                'parent_id' => null,
                'page_id' => null,
                'title' => 'About',
                'url' => '/about',
                'order' => 2,
                'visibility' => 'all',
                'admin_only' => false,
            ],
            [
                'menu_id' => $mainMenu->id,
                'parent_id' => null,
                'page_id' => null,
                'title' => 'Contact',
                'url' => '/contact',
                'order' => 3,
                'visibility' => 'all',
                'admin_only' => false,
            ],
            [
                'menu_id' => $mainMenu->id,
                'parent_id' => null,
                'page_id' => null,
                'title' => 'Login',
                'url' => '/redirect/auth',
                'order' => 4,
                'visibility' => 'guest',
                'admin_only' => false,
            ],
            [
                'menu_id' => $mainMenu->id,
                'parent_id' => null,
                'page_id' => null,
                'title' => 'Dashboard',
                'url' => '/redirect/account',
                'order' => 5,
                'visibility' => 'auth',
                'admin_only' => false,
            ],
        ]);



        /**
         * Create default account and admin menus
         */
        $accountMenu = Menu::factory()->create([
            'name' => 'Account menu',
            'location' => 'account',
            'description' => 'The main navigation menu for the account section.',
            'locked' => true,
        ]);

        MenuItem::factory()->createMany([
            [
                'menu_id' => $accountMenu->id,
                'parent_id' => null,
                'page_id' => null,
                'title' => 'Profile',
                'url' => '/redirect/profile',
                'order' => 1,
                'visibility' => 'auth',
                'admin_only' => false,
            ],
        ]);

        $adminMenu = Menu::factory()->create([
            'name' => 'Admin menu',
            'location' => 'admin',
            'description' => 'The main navigation menu for the admin section.',
            'locked' => true,
        ]);

        $contentItem = MenuItem::factory()->create([
            'menu_id' => $adminMenu->id,
            'parent_id' => null,
            'page_id' => null,
            'title' => 'Content',
            'url' => '#',
            'order' => 1,
            'visibility' => 'auth',
            'admin_only' => true,
        ]);

        $managementItem = MenuItem::factory()->create([
            'menu_id' => $adminMenu->id,
            'parent_id' => null,
            'page_id' => null,
            'title' => 'Management',
            'url' => '#',
            'order' => 2,
            'visibility' => 'auth',
            'admin_only' => true,
        ]);

        MenuItem::factory()->createMany([
            [
                'menu_id' => $adminMenu->id,
                'parent_id' => $contentItem->id,
                'page_id' => null,
                'title' => 'Pages',
                'url' => route('dashboard.pages'),
                'order' => 1,
                'visibility' => 'auth',
                'admin_only' => true,
            ],
            [
                'menu_id' => $adminMenu->id,
                'parent_id' => $contentItem->id,
                'page_id' => null,
                'title' => 'Menus',
                'url' => route('dashboard.menus'),
                'order' => 2,
                'visibility' => 'auth',
                'admin_only' => true,
            ],
            [
                'menu_id' => $adminMenu->id,
                'parent_id' => $contentItem->id,
                'page_id' => null,
                'title' => 'Media',
                'url' => route('dashboard.media'),
                'order' => 3,
                'visibility' => 'auth',
                'admin_only' => true,
            ],
            [
                'menu_id' => $adminMenu->id,
                'parent_id' => $contentItem->id,
                'page_id' => null,
                'title' => 'Products',
                'url' => route('dashboard.products'),
                'order' => 4,
                'visibility' => 'auth',
                'admin_only' => true,
            ],
            [
                'menu_id' => $adminMenu->id,
                'parent_id' => $contentItem->id,
                'page_id' => null,
                'title' => 'Orders',
                'url' => route('dashboard.orders'),
                'order' => 5,
                'visibility' => 'auth',
                'admin_only' => true,
            ],
            [
                'menu_id' => $adminMenu->id,
                'parent_id' => $contentItem->id,
                'page_id' => null,
                'title' => 'Contact',
                'url' => route('dashboard.contact'),
                'order' => 6,
                'visibility' => 'auth',
                'admin_only' => true,
            ],
        ]);

        MenuItem::factory()->createMany([
            [
                'menu_id' => $adminMenu->id,
                'parent_id' => $managementItem->id,
                'page_id' => null,
                'title' => 'Users',
                'url' => route('dashboard.users'),
                'order' => 3,
                'visibility' => 'auth',
                'admin_only' => true,
            ],
            [
                'menu_id' => $adminMenu->id,
                'parent_id' => $managementItem->id,
                'page_id' => null,
                'title' => 'Roles',
                'url' => route('dashboard.roles'),
                'order' => 4,
                'visibility' => 'auth',
                'admin_only' => true,
            ],
        ]);



        /** 
         * Order statuses
         */

        OrderStatus::factory()->createMany([
            ['name' => 'Pending'],
            ['name' => 'Processing'],
            ['name' => 'Completed'],
            ['name' => 'Cancelled'],
        ]);


        $users = unserialize(env('USER_DATA', 'a:0:{}'));

        foreach ($users as $user) {
            User::factory()->create($user);
        }

    }
}
