<?php

class UserController extends Controller
{
    public function index()
    {
        $users = (new User)->all();
        $this->view('user/index', compact('users'));
    }

    public function create()
    {
        $this->view('user/create');
    }

    // public function store()
    // {
    //     (new User)->store($_POST);
    //     header("Location: /user");
    //     exit;
    // }

    public function store() {
        (new User)->store(
            $_POST['username'],
            $_POST['password'],
            $_POST['role']
        );
        header("Location: /user");
        exit;
    }

    public function edit()
    {
        $user = (new User)->find($_GET['id']);
        $this->view('user/edit', compact('user'));
    }

    public function update()
    {
        (new User)->update($_POST['id'], $_POST);
        header("Location: /user");
        exit;
    }

    public function delete()
    {
        (new User)->delete($_GET['id']);
        header("Location: /user");
        exit;
    }
}
