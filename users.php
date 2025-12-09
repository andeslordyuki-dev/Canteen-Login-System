<?php
session_start();
$user_file = 'users.json';

function getUsers() {
    global $user_file;
    if (!file_exists($user_file)) return [];
    $json = file_get_contents($user_file);
    return json_decode($json, true);
}

function addUser($username, $password) {
    global $user_file;
    $users = getUsers();
    foreach ($users as $user) {
        if ($user['username'] === $username) return false;
    }
    $users[] = ['username' => $username, 'password' => $password];
    file_put_contents($user_file, json_encode($users));
    return true;
}

function login($username, $password) {
    $users = getUsers();
    foreach ($users as $user) {
        if ($user['username'] === $username && $user['password'] === $password) return true;
    }
    return false;
}
?>