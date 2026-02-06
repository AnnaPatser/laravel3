<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    // 1-2
    public function show()
    {
        return 'Это метод show контроллера UserController';
    }
    
    // 3
    public function all()
    {
        return 'Список всех пользователей';
    }
    
    // 4
    public function showByName($name)
    {
        return 'Пользователь: ' . $name;
    }
    
    //5
    public function showCity($name)
    {
        $users = [
            'user1' => 'city1',
            'user2' => 'city2',
            'user3' => 'city3',
            'user4' => 'city4',
            'user5' => 'city5',
        ];
        
        return $users[$name] ?? 'Город не найден';
    }
}