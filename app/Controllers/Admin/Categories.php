<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use CodeIgniter\Exceptions\PageNotFoundException;
use App\Models\CategoryModel;

class Categories extends BaseController
{
    private const CREATE_RULES = [
        'name' => 'required|min_length[2]|max_length[100]',
        'type' => 'required|in_list[makanan,minuman]',
    ];

    private function requireRead(): ?\CodeIgniter\HTTP\RedirectResponse
    {
        if (!has_permission('menus', 'read')) {
            return redirect()->to('/dashboard')->with('error', 'Anda tidak memiliki akses ke halaman tersebut');
        }
        return null;
    }

    private function requireWrite(): ?\CodeIgniter\HTTP\RedirectResponse
    {
        if (!has_permission('menus', 'write')) {
            return redirect()->to('/dashboard')->with('error', 'Anda tidak memiliki akses untuk melakukan tindakan tersebut');
        }
        return null;
    }

    public function index()
    {
        if ($redirect = $this->requireRead()) return $redirect;
        $model = new CategoryModel();

        return view('Admin/Categories/index', [
            'pageTitle'  => 'Category Management',
            'categories' => $model->orderBy('created_at', 'DESC')->findAll(),
        ]);
    }

    public function create()
    {
        if ($redirect = $this->requireWrite()) return $redirect;
        return view('Admin/Categories/create', $this->formViewData(
            'Create Category',
            '/admin/categories',
            'post',
            'Simpan Category'
        ));
    }

    public function store()
    {
        if ($redirect = $this->requireWrite()) return $redirect;
        $form = $this->incomingFormData();

        if (! $this->validate(self::CREATE_RULES, $this->validationMessages())) {
            return view('Admin/Categories/create', $this->formViewData(
                'Create Category',
                '/admin/categories',
                'post',
                'Simpan Category',
                $form,
                $this->validator
            ));
        }

        $model = new CategoryModel();
        $model->insert($form);

        return redirect()->to('/admin/categories')->with('success', 'Kategori baru berhasil dibuat');
    }

    public function edit(int $id)
    {
        if ($redirect = $this->requireWrite()) return $redirect;
        $model = new CategoryModel();
        $category = $model->find($id);

        if (! $category) {
            throw new PageNotFoundException('Kategori tidak ditemukan');
        }

        return view('Admin/Categories/edit', $this->formViewData(
            'Edit Category',
            '/admin/categories/' . $id,
            'put',
            'Update Category',
            $this->formFromCategory($category),
            null,
            true,
            $id
        ));
    }

    public function update(int $id)
    {
        if ($redirect = $this->requireWrite()) return $redirect;
        $model = new CategoryModel();
        $category = $model->find($id);

        if (! $category) {
            throw new PageNotFoundException('Kategori tidak ditemukan');
        }

        $form = $this->incomingFormData();

        if (! $this->validate(self::CREATE_RULES, $this->validationMessages())) {
            return view('Admin/Categories/edit', $this->formViewData(
                'Edit Category',
                '/admin/categories/' . $id,
                'put',
                'Update Category',
                $form,
                $this->validator,
                true,
                $id
            ));
        }

        $model->update($id, $form);

        return redirect()->to('/admin/categories')->with('success', 'Kategori berhasil diperbarui');
    }

    public function delete(int $id)
    {
        if ($redirect = $this->requireWrite()) return $redirect;
        $model = new CategoryModel();

        if (! $model->find($id)) {
            throw new PageNotFoundException('Kategori tidak ditemukan');
        }

        $model->delete($id);

        return redirect()->to('/admin/categories')->with('success', 'Kategori berhasil dihapus');
    }

    private function incomingFormData(): array
    {
        return [
            'name' => trim((string) $this->request->getPost('name')),
            'type' => $this->request->getPost('type') ?: 'makanan',
        ];
    }

    private function formFromCategory(object $category): array
    {
        return [
            'name' => $category->name ?? '',
            'type' => $category->type ?? 'makanan',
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
        ?int $categoryId = null
    ): array {
        return [
            'pageTitle'   => $pageTitle,
            'formAction'  => $formAction,
            'formMethod'  => $formMethod,
            'submitLabel' => $submitLabel,
            'form'        => $form ?: [
                'name' => '',
                'type' => 'makanan',
            ],
            'validation'  => $validation,
            'isEdit'      => $isEdit,
            'categoryId'  => $categoryId,
        ];
    }

    private function validationMessages(): array
    {
        return [
            'name' => [
                'required'   => 'Nama kategori wajib diisi.',
                'min_length' => 'Nama kategori minimal 2 karakter.',
                'max_length' => 'Nama kategori maksimal 100 karakter.',
            ],
            'type' => [
                'required' => 'Tipe kategori wajib dipilih.',
                'in_list'  => 'Tipe kategori tidak valid.',
            ],
        ];
    }
}
