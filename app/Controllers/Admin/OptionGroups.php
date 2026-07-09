<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use CodeIgniter\Exceptions\PageNotFoundException;
use App\Models\MenuOptionGroupModel;
use App\Models\MenuOptionValueModel;

class OptionGroups extends BaseController
{
    private const CREATE_RULES = [
        'name' => 'required|min_length[2]|max_length[100]',
        'type' => 'required|in_list[select,checkbox]',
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
        $model = new MenuOptionGroupModel();

        return view('Admin/OptionGroups/index', [
            'pageTitle' => 'Opsi Menu',
            'groups'    => $model->getAllWithValues(),
        ]);
    }

    public function create()
    {
        if ($redirect = $this->requireWrite()) return $redirect;
        return view('Admin/OptionGroups/create', $this->formViewData(
            'Tambah Opsi Menu',
            '/admin/option-groups',
            'post',
            'Simpan Opsi'
        ));
    }

    public function store()
    {
        if ($redirect = $this->requireWrite()) return $redirect;
        $form = $this->incomingFormData();

        if (! $this->validate(self::CREATE_RULES, $this->validationMessages())) {
            return view('Admin/OptionGroups/create', $this->formViewData(
                'Tambah Opsi Menu',
                '/admin/option-groups',
                'post',
                'Simpan Opsi',
                $form,
                $this->validator
            ));
        }

        $groupModel = new MenuOptionGroupModel();
        $groupId = $groupModel->insert($form);

        $this->syncValues($groupId);

        return redirect()->to('/admin/option-groups')->with('success', 'Opsi menu baru berhasil dibuat');
    }

    public function edit(int $id)
    {
        if ($redirect = $this->requireWrite()) return $redirect;
        $model = new MenuOptionGroupModel();
        $group = $model->getWithValues($id);

        if (! $group) {
            throw new PageNotFoundException('Opsi tidak ditemukan');
        }

        return view('Admin/OptionGroups/edit', $this->formViewData(
            'Edit Opsi Menu',
            '/admin/option-groups/' . $id,
            'put',
            'Update Opsi',
            $this->formFromGroup($group),
            null,
            true,
            $id,
            $group
        ));
    }

    public function update(int $id)
    {
        if ($redirect = $this->requireWrite()) return $redirect;
        $model = new MenuOptionGroupModel();
        $group = $model->find($id);

        if (! $group) {
            throw new PageNotFoundException('Opsi tidak ditemukan');
        }

        $form = $this->incomingFormData();

        if (! $this->validate(self::CREATE_RULES, $this->validationMessages())) {
            $groupWithValues = $model->getWithValues($id);
            return view('Admin/OptionGroups/edit', $this->formViewData(
                'Edit Opsi Menu',
                '/admin/option-groups/' . $id,
                'put',
                'Update Opsi',
                $form,
                $this->validator,
                true,
                $id,
                $groupWithValues
            ));
        }

        $model->update($id, $form);
        $this->syncValues($id);

        return redirect()->to('/admin/option-groups')->with('success', 'Opsi menu berhasil diperbarui');
    }

    public function delete(int $id)
    {
        if ($redirect = $this->requireWrite()) return $redirect;
        $model = new MenuOptionGroupModel();

        if (! $model->find($id)) {
            throw new PageNotFoundException('Opsi tidak ditemukan');
        }

        $model->delete($id);

        return redirect()->to('/admin/option-groups')->with('success', 'Opsi menu berhasil dihapus');
    }

    private function syncValues(int $groupId): void
    {
        $valueModel = new MenuOptionValueModel();

        $valueModel->where('group_id', $groupId)->delete();

        $labels = $this->request->getPost('values[label]');
        if (! $labels || ! is_array($labels)) {
            return;
        }

        $priceModifiers = $this->request->getPost('values[price_modifier]') ?? [];
        $sortOrders     = $this->request->getPost('values[sort_order]') ?? [];
        $defaults       = $this->request->getPost('values[is_default]') ?? [];

        $data = [];
        foreach ($labels as $i => $label) {
            $label = trim((string) $label);
            if ($label === '') continue;

            $data[] = [
                'group_id'       => $groupId,
                'label'          => $label,
                'price_modifier' => isset($priceModifiers[$i]) ? (int) $priceModifiers[$i] : 0,
                'sort_order'     => isset($sortOrders[$i]) ? (int) $sortOrders[$i] : 0,
                'is_default'     => (isset($defaults[$i]) && $defaults[$i] === '1') ? '1' : '0',
            ];
        }

        if (! empty($data)) {
            $valueModel->insertBatch($data);
        }
    }

    private function incomingFormData(): array
    {
        return [
            'name'        => trim((string) $this->request->getPost('name')),
            'type'        => $this->request->getPost('type') ?: 'select',
            'is_required' => $this->request->getPost('is_required') ? '1' : '0',
            'sort_order'  => (int) ($this->request->getPost('sort_order') ?? 0),
            'is_active'   => $this->request->getPost('is_active') ? '1' : '0',
        ];
    }

    private function formFromGroup(object $group): array
    {
        return [
            'name'        => $group->name ?? '',
            'type'        => $group->type ?? 'select',
            'is_required' => ($group->is_required ?? false) ? '1' : '0',
            'sort_order'  => (string) ($group->sort_order ?? 0),
            'is_active'   => ($group->is_active ?? true) ? '1' : '0',
            'values'      => isset($group->values) ? array_map(function ($v) {
                return [
                    'id'             => $v->id ?? '',
                    'label'          => $v->label ?? '',
                    'price_modifier' => $v->price_modifier ?? '0',
                    'sort_order'     => (string) ($v->sort_order ?? 0),
                    'is_default'     => ($v->is_default ?? false) ? '1' : '0',
                ];
            }, $group->values) : [],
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
        ?int $groupId = null,
        ?object $group = null
    ): array {
        $default = [
            'name'        => '',
            'type'        => 'select',
            'is_required' => '0',
            'sort_order'  => '0',
            'is_active'   => '1',
            'values'      => [],
        ];

        return [
            'pageTitle'   => $pageTitle,
            'formAction'  => $formAction,
            'formMethod'  => $formMethod,
            'submitLabel' => $submitLabel,
            'form'        => $form ? array_merge($default, $form) : $default,
            'validation'  => $validation,
            'isEdit'      => $isEdit,
            'groupId'     => $groupId,
            'group'       => $group,
        ];
    }

    private function validationMessages(): array
    {
        return [
            'name' => [
                'required'   => 'Nama opsi wajib diisi.',
                'min_length' => 'Nama opsi minimal 2 karakter.',
                'max_length' => 'Nama opsi maksimal 100 karakter.',
            ],
            'type' => [
                'required' => 'Tipe opsi wajib dipilih.',
                'in_list'  => 'Tipe opsi tidak valid.',
            ],
        ];
    }
}
