<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use CodeIgniter\Exceptions\PageNotFoundException;
use App\Models\UserModel;

class Users extends BaseController
{
    private const ROLES = ['admin', 'kasir', 'kitchen', 'barista', 'qc'];

    private const CREATE_RULES = [
        'name'             => 'required|min_length[3]|max_length[100]',
        'email'            => 'required|valid_email|is_unique[users.email]|max_length[100]',
        'role'             => 'required|in_list[admin,kasir,kitchen,barista,qc]',
        'password'         => 'required|min_length[8]',
        'confirm_password' => 'required|matches[password]',
        'is_active'        => 'required|in_list[0,1]',
    ];

    public function index()
    {
        $userModel = new UserModel();

        return view('Admin/Users/index', [
            'pageTitle'     => 'User Management',
            'users'         => $userModel->orderBy('created_at', 'DESC')->findAll(),
            'currentUserId' => (int) session()->get('id'),
        ]);
    }

    public function create()
    {
        return view('Admin/Users/create', $this->formViewData(
            'Create User',
            '/admin/users',
            'post',
            'Simpan User'
        ));
    }

    public function store()
    {
        $form = $this->incomingFormData();

        if (! $this->validate(self::CREATE_RULES, $this->validationMessages())) {
            return view('Admin/Users/create', $this->formViewData(
                'Create User',
                '/admin/users',
                'post',
                'Simpan User',
                $form,
                $this->validator
            ));
        }

        $userModel = new UserModel();

        $userModel->insert([
            'name'       => $form['name'],
            'email'      => $form['email'],
            'password'   => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'       => $form['role'],
            'is_active'  => $form['is_active'] === '1',
        ]);

        return redirect()->to('/admin/users')->with('success', 'User baru berhasil dibuat');
    }

    public function edit(int $id)
    {
        $userModel = new UserModel();
        $user = $userModel->find($id);

        if (! $user) {
            throw new PageNotFoundException('User tidak ditemukan');
        }

        return view('Admin/Users/edit', $this->formViewData(
            'Edit User',
            '/admin/users/' . $id,
            'put',
            'Update User',
            $this->formFromUser($user),
            null,
            true,
            $id
        ));
    }

    public function update(int $id)
    {
        $userModel = new UserModel();
        $user = $userModel->find($id);

        if (! $user) {
            throw new PageNotFoundException('User tidak ditemukan');
        }

        $form = $this->incomingFormData();
        $password = trim((string) $this->request->getPost('password'));

        $rules = [
            'name'             => 'required|min_length[3]|max_length[100]',
            'email'            => 'required|valid_email|max_length[100]|is_unique[users.email,id,' . $id . ']',
            'role'             => 'required|in_list[admin,kasir,kitchen,barista,qc]',
            'password'         => 'permit_empty|min_length[8]',
            'confirm_password' => 'permit_empty|matches[password]',
            'is_active'        => 'required|in_list[0,1]',
        ];

        if (! $this->validate($rules, $this->validationMessages(true))) {
            return view('Admin/Users/edit', $this->formViewData(
                'Edit User',
                '/admin/users/' . $id,
                'put',
                'Update User',
                $form,
                $this->validator,
                true,
                $id
            ));
        }

        $data = [
            'name'      => $form['name'],
            'email'     => $form['email'],
            'role'      => $form['role'],
            'is_active' => $form['is_active'] === '1',
        ];

        if ($password !== '') {
            $data['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        $userModel->update($id, $data);

        if ((int) session()->get('id') === $id) {
            session()->set([
                'name' => $data['name'],
                'role' => $data['role'],
            ]);
        }

        return redirect()->to('/admin/users')->with('success', 'User berhasil diperbarui');
    }

    public function delete(int $id)
    {
        if ((int) session()->get('id') === $id) {
            return redirect()->to('/admin/users')->with('error', 'Anda tidak bisa menghapus akun sendiri');
        }

        $userModel = new UserModel();

        if (! $userModel->find($id)) {
            throw new PageNotFoundException('User tidak ditemukan');
        }

        $userModel->delete($id);

        return redirect()->to('/admin/users')->with('success', 'User berhasil dihapus');
    }

    private function incomingFormData(): array
    {
        return [
            'name'      => trim((string) $this->request->getPost('name')),
            'email'     => trim((string) $this->request->getPost('email')),
            'role'      => trim((string) $this->request->getPost('role')),
            'is_active' => $this->request->getPost('is_active') ? '1' : '0',
        ];
    }

    private function formFromUser(object $user): array
    {
        return [
            'name'      => $user->name ?? '',
            'email'     => $user->email ?? '',
            'role'      => $user->role ?? 'kasir',
            'is_active' => (string) (($user->is_active ?? true) ? '1' : '0'),
        ];
    }

    private function formViewData(
        string $pageTitle,
        string $formAction,
        string $formMethod,
        string $submitLabel,
        array $form = [],
        $validation = null,
        bool $isEdit = false,
        ?int $userId = null
    ): array {
        return [
            'pageTitle'   => $pageTitle,
            'roles'       => self::ROLES,
            'formAction'  => $formAction,
            'formMethod'  => $formMethod,
            'submitLabel' => $submitLabel,
            'form'        => $form ?: [
                'name'      => '',
                'email'     => '',
                'role'      => 'kasir',
                'is_active' => '1',
            ],
            'validation'  => $validation,
            'isEdit'      => $isEdit,
            'userId'      => $userId,
        ];
    }

    private function validationMessages(bool $isEdit = false): array
    {
        $messages = [
            'name' => [
                'required'   => 'Nama wajib diisi.',
                'min_length' => 'Nama minimal 3 karakter.',
                'max_length' => 'Nama maksimal 100 karakter.',
            ],
            'email' => [
                'required'   => 'Email wajib diisi.',
                'valid_email' => 'Format email tidak valid.',
                'is_unique'   => 'Email ini sudah digunakan.',
                'max_length'  => 'Email maksimal 100 karakter.',
            ],
            'role' => [
                'required' => 'Role wajib dipilih.',
                'in_list'  => 'Role tidak valid.',
            ],
            'is_active' => [
                'required' => 'Status wajib dipilih.',
                'in_list'  => 'Status tidak valid.',
            ],
        ];

        if ($isEdit) {
            $messages['password'] = [
                'min_length' => 'Password minimal 8 karakter.',
            ];
            $messages['confirm_password'] = [
                'matches' => 'Konfirmasi password harus sama.',
            ];
        } else {
            $messages['password'] = [
                'required'   => 'Password wajib diisi.',
                'min_length' => 'Password minimal 8 karakter.',
            ];
            $messages['confirm_password'] = [
                'required' => 'Konfirmasi password wajib diisi.',
                'matches'  => 'Konfirmasi password harus sama.',
            ];
        }

        return $messages;
    }
}