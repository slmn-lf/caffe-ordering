<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use CodeIgniter\Exceptions\PageNotFoundException;
use App\Models\AreaModel;

class Areas extends BaseController
{
    private const CREATE_RULES = [
        'name'      => 'required|min_length[2]|max_length[255]',
        'is_active' => 'required|in_list[0,1]',
    ];

    private function requireRead(): ?\CodeIgniter\HTTP\RedirectResponse
    {
        if (!has_permission('areas', 'read')) {
            return redirect()->to('/dashboard')->with('error', 'Anda tidak memiliki akses ke halaman tersebut');
        }
        return null;
    }

    private function requireWrite(): ?\CodeIgniter\HTTP\RedirectResponse
    {
        if (!has_permission('areas', 'write')) {
            return redirect()->to('/dashboard')->with('error', 'Anda tidak memiliki akses untuk melakukan tindakan tersebut');
        }
        return null;
    }

    public function index()
    {
        if ($redirect = $this->requireRead()) return $redirect;
        $areaModel = new AreaModel();

        return view('Admin/Areas/index', [
            'pageTitle' => 'Area Management',
            'areas'     => $areaModel->orderBy('created_at', 'DESC')->findAll(),
        ]);
    }

    public function create()
    {
        if ($redirect = $this->requireWrite()) return $redirect;
        return view('Admin/Areas/create', $this->formViewData(
            'Create Area',
            '/admin/areas',
            'post',
            'Simpan Area'
        ));
    }

    public function store()
    {
        if ($redirect = $this->requireWrite()) return $redirect;
        $form = $this->incomingFormData();

        if (! $this->validate(self::CREATE_RULES, $this->validationMessages())) {
            return view('Admin/Areas/create', $this->formViewData(
                'Create Area',
                '/admin/areas',
                'post',
                'Simpan Area',
                $form,
                $this->validator
            ));
        }

        $areaModel = new AreaModel();
        $areaModel->insert($form);

        return redirect()->to('/admin/areas')->with('success', 'Area baru berhasil dibuat');
    }

    public function edit(int $id)
    {
        if ($redirect = $this->requireWrite()) return $redirect;
        $areaModel = new AreaModel();
        $area = $areaModel->find($id);

        if (! $area) {
            throw new PageNotFoundException('Area tidak ditemukan');
        }

        return view('Admin/Areas/edit', $this->formViewData(
            'Edit Area',
            '/admin/areas/' . $id,
            'put',
            'Update Area',
            $this->formFromArea($area),
            null,
            true,
            $id
        ));
    }

    public function update(int $id)
    {
        if ($redirect = $this->requireWrite()) return $redirect;
        $areaModel = new AreaModel();
        $area = $areaModel->find($id);

        if (! $area) {
            throw new PageNotFoundException('Area tidak ditemukan');
        }

        $form = $this->incomingFormData();

        $rules = [
            'name'      => 'required|min_length[2]|max_length[255]',
            'is_active' => 'required|in_list[0,1]',
        ];

        if (! $this->validate($rules, $this->validationMessages())) {
            return view('Admin/Areas/edit', $this->formViewData(
                'Edit Area',
                '/admin/areas/' . $id,
                'put',
                'Update Area',
                $form,
                $this->validator,
                true,
                $id
            ));
        }

        $areaModel->update($id, $form);

        return redirect()->to('/admin/areas')->with('success', 'Area berhasil diperbarui');
    }

    public function delete(int $id)
    {
        if ($redirect = $this->requireWrite()) return $redirect;
        $areaModel = new AreaModel();

        if (! $areaModel->find($id)) {
            throw new PageNotFoundException('Area tidak ditemukan');
        }

        $areaModel->delete($id);

        return redirect()->to('/admin/areas')->with('success', 'Area berhasil dihapus');
    }

    private function incomingFormData(): array
    {
        return [
            'name'      => trim((string) $this->request->getPost('name')),
            'is_active' => $this->request->getPost('is_active') ? '1' : '0',
        ];
    }

    private function formFromArea(object $area): array
    {
        return [
            'name'      => $area->name ?? '',
            'is_active' => (string) (($area->is_active ?? true) ? '1' : '0'),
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
        ?int $areaId = null
    ): array {
        return [
            'pageTitle'   => $pageTitle,
            'formAction'  => $formAction,
            'formMethod'  => $formMethod,
            'submitLabel' => $submitLabel,
            'form'        => $form ?: [
                'name'      => '',
                'is_active' => '1',
            ],
            'validation'  => $validation,
            'isEdit'      => $isEdit,
            'areaId'      => $areaId,
        ];
    }

    private function validationMessages(): array
    {
        return [
            'name' => [
                'required'   => 'Nama area wajib diisi.',
                'min_length' => 'Nama area minimal 2 karakter.',
                'max_length' => 'Nama area maksimal 255 karakter.',
            ],
            'is_active' => [
                'required' => 'Status wajib dipilih.',
                'in_list'  => 'Status tidak valid.',
            ],
        ];
    }
}
