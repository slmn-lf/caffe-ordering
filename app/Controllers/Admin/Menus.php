<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use CodeIgniter\Exceptions\PageNotFoundException;
use App\Models\MenuModel;
use App\Models\CategoryModel;
use App\Models\MenuOptionGroupModel;
use App\Models\MenuOptionAssignmentModel;
use App\Models\MenuOptionValueModel;

class Menus extends BaseController
{
    private const CREATE_RULES = [
        'category_id' => 'required|is_not_unique[categories.id]',
        'name'        => 'required|min_length[2]|max_length[100]',
        'price'       => 'required|integer|greater_than[0]',
        'description' => 'permit_empty|max_length[2000]',
        'is_active'   => 'required|in_list[0,1]',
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
        $menuModel = new MenuModel();
        $catModel  = new CategoryModel();

        $menus = $menuModel->select('menus.*, categories.name as category_name, categories.type as category_type')
            ->join('categories', 'categories.id = menus.category_id')
            ->orderBy('menus.created_at', 'DESC')
            ->findAll();

        return view('Admin/Menus/index', [
            'pageTitle' => 'Menu Management',
            'menus'     => $menus,
            'categories' => $catModel->findAll(),
        ]);
    }

    public function create()
    {
        if ($redirect = $this->requireWrite()) return $redirect;
        $catModel = new CategoryModel();

        return view('Admin/Menus/create', $this->formViewData(
            'Create Menu',
            '/admin/menus',
            'post',
            'Simpan Menu',
            [],
            null,
            false,
            null,
            $catModel->findAll()
        ));
    }

    public function store()
    {
        if ($redirect = $this->requireWrite()) return $redirect;
        $catModel = new CategoryModel();

        $form = $this->incomingFormData();

        if (! $this->validate(self::CREATE_RULES, $this->validationMessages())) {
            return view('Admin/Menus/create', $this->formViewData(
                'Create Menu',
                '/admin/menus',
                'post',
                'Simpan Menu',
                $form,
                $this->validator,
                false,
                null,
                $catModel->findAll()
            ));
        }

        $images = $this->handleImagesUpload();
        if (empty($images)) {
            $msg = session()->getFlashdata('error') ?: 'Minimal 1 gambar harus diupload.';
            return redirect()->back()->with('error', $msg)->withInput();
        }
        $form['images'] = json_encode($images);

        $menuModel = new MenuModel();
        $menuId = $menuModel->insert($form);

        $newGroupIds = $this->syncNewOptionGroups();
        $this->syncOptionAssignments($menuId, $newGroupIds);

        return redirect()->to('/admin/menus')->with('success', 'Menu baru berhasil dibuat');
    }

    public function edit(int $id)
    {
        if ($redirect = $this->requireWrite()) return $redirect;
        $menuModel = new MenuModel();
        $menu = $menuModel->find($id);

        if (! $menu) {
            throw new PageNotFoundException('Menu tidak ditemukan');
        }

        $catModel = new CategoryModel();

        return view('Admin/Menus/edit', $this->formViewData(
            'Edit Menu',
            '/admin/menus/' . $id,
            'put',
            'Update Menu',
            $this->formFromMenu($menu),
            null,
            true,
            $id,
            $catModel->findAll(),
            $menu
        ));
    }

    public function update(int $id)
    {
        if ($redirect = $this->requireWrite()) return $redirect;
        $menuModel = new MenuModel();
        $menu = $menuModel->find($id);

        if (! $menu) {
            throw new PageNotFoundException('Menu tidak ditemukan');
        }

        $catModel = new CategoryModel();
        $form = $this->incomingFormData();

        $rules = [
            'category_id' => 'required|is_not_unique[categories.id]',
            'name'        => 'required|min_length[2]|max_length[100]',
            'price'       => 'required|integer|greater_than[0]',
            'description' => 'permit_empty|max_length[2000]',
            'is_active'   => 'required|in_list[0,1]',
        ];

        if (! $this->validate($rules, $this->validationMessages())) {
            return view('Admin/Menus/edit', $this->formViewData(
                'Edit Menu',
                '/admin/menus/' . $id,
                'put',
                'Update Menu',
                $form,
                $this->validator,
                true,
                $id,
                $catModel->findAll()
            ));
        }

        $existingImages = is_string($menu->images) ? json_decode($menu->images, true) : $menu->images;
        if (!is_array($existingImages)) $existingImages = [];

        $removed = $this->request->getPost('removed_images') ?? [];
        $kept = array_values(array_diff($existingImages, $removed));

        foreach ($removed as $img) {
            @unlink(FCPATH . 'uploads/menus/' . $img);
        }

        $newUploads = $this->handleImagesUpload();

        if ($newUploads !== null) {
            if (empty($newUploads)) {
                $msg = session()->getFlashdata('error') ?: 'Gambar tidak valid.';
                return redirect()->back()->with('error', $msg)->withInput();
            }
            $final = array_merge($kept, $newUploads);
        } else {
            $final = $kept;
        }

        $count = count($final);
        if ($count < 1 || $count > 3) {
            return redirect()->back()->with('error', 'Jumlah gambar harus antara 1-3.')->withInput();
        }

        $form['images'] = json_encode($final);

        $menuModel->update($id, $form);
        $newGroupIds = $this->syncNewOptionGroups();
        $this->syncOptionAssignments($id, $newGroupIds);

        return redirect()->to('/admin/menus')->with('success', 'Menu berhasil diperbarui');
    }

    public function delete(int $id)
    {
        if ($redirect = $this->requireWrite()) return $redirect;
        $menuModel = new MenuModel();
        $menu = $menuModel->find($id);

        if (! $menu) {
            throw new PageNotFoundException('Menu tidak ditemukan');
        }

        $oldImages = is_string($menu->images) ? json_decode($menu->images, true) : $menu->images;
        if (is_array($oldImages)) {
            foreach ($oldImages as $img) {
                @unlink(FCPATH . 'uploads/menus/' . $img);
            }
        }

        $menuModel->delete($id);

        return redirect()->to('/admin/menus')->with('success', 'Menu berhasil dihapus');
    }

    private function syncOptionAssignments(int $menuId, array $extraGroupIds = []): void
    {
        $assignmentModel = new MenuOptionAssignmentModel();
        $groupIds = $this->request->getPost('option_groups');

        if (! empty($groupIds) && is_array($groupIds)) {
            $groupIds = array_merge($groupIds, $extraGroupIds);
        } else {
            $groupIds = $extraGroupIds;
        }

        $assignmentModel->setForMenu($menuId, $groupIds);
    }

    private function syncNewOptionGroups(): array
    {
        $newGroups = $this->request->getPost('new_option_groups');
        if (empty($newGroups) || ! is_array($newGroups)) {
            return [];
        }

        $groupModel = new MenuOptionGroupModel();
        $valueModel = new MenuOptionValueModel();
        $createdIds = [];

        foreach ($newGroups as $data) {
            $name = trim((string) ($data['name'] ?? ''));
            if ($name === '') {
                continue;
            }

            $type       = ($data['type'] ?? 'select') === 'checkbox' ? 'checkbox' : 'select';
            $isRequired = ! empty($data['is_required']) ? '1' : '0';

            $groupId = $groupModel->insert([
                'name'        => $name,
                'type'        => $type,
                'is_required' => $isRequired,
                'sort_order'  => 0,
                'is_active'   => '1',
            ]);

            $defaultIdx = isset($data['default_idx']) ? (int) $data['default_idx'] : -1;

            if (! empty($data['values']) && is_array($data['values'])) {
                $valuesData = [];
                foreach ($data['values'] as $i => $v) {
                    $label = trim((string) ($v['label'] ?? ''));
                    if ($label === '') {
                        continue;
                    }
                    $valuesData[] = [
                        'group_id'       => $groupId,
                        'label'          => $label,
                        'price_modifier' => (int) ($v['price_modifier'] ?? 0),
                        'sort_order'     => (int) ($v['sort_order'] ?? 0),
                        'is_default'     => ($i === $defaultIdx) ? '1' : '0',
                    ];
                }
                if (! empty($valuesData)) {
                    $valueModel->insertBatch($valuesData);
                }
            }

            $createdIds[] = $groupId;
        }

        return $createdIds;
    }

    private function handleImagesUpload(): ?array
    {
        $files = $this->request->getFileMultiple('images');

        if (! $files || ! is_array($files)) {
            return null;
        }

        $hasActualFile = false;
        foreach ($files as $file) {
            if ($file && $file->isValid()) {
                $hasActualFile = true;
                break;
            }
        }
        if (! $hasActualFile) {
            return null;
        }

        $maxSize = 2 * 1024 * 1024;
        $validTypes = ['image/jpeg', 'image/png', 'image/webp'];

        // PASS 1: Validasi semua file dulu
        foreach ($files as $file) {
            if (! $file || ! $file->isValid() || $file->hasMoved()) {
                return $this->uploadError('Minimal 1 gambar harus diupload.');
            }
            if (! in_array($file->getMimeType(), $validTypes, true)) {
                return $this->uploadError('Format gambar harus JPG, PNG, atau WEBP.');
            }
            if ($file->getSize() > $maxSize) {
                return $this->uploadError('Ukuran gambar maksimal 2MB per file.');
            }
        }

        $finalDir = FCPATH . 'uploads/menus';
        $tempDir  = $finalDir . '/.tmp';

        if (! is_dir($tempDir)) {
            mkdir($tempDir, 0755, true);
        }

        // PASS 2: Move semua file ke temp dir
        $tempFiles = [];
        foreach ($files as $file) {
            try {
                $newName = $file->getRandomName();
                $file->move($tempDir, $newName);
                $tempFiles[] = $newName;
            } catch (\Throwable $e) {
                $this->cleanupDir($tempDir, $tempFiles);
                return $this->uploadError('Gagal mengupload gambar: ' . $e->getMessage());
            }
        }

        $count = count($tempFiles);

        if ($count === 0) {
            $this->cleanupDir($tempDir, $tempFiles);
            return $this->uploadError('Minimal 1 gambar harus diupload.');
        }

        if ($count > 3) {
            $this->cleanupDir($tempDir, $tempFiles);
            return $this->uploadError('Maksimal 3 gambar.');
        }

        if (! is_dir($finalDir)) {
            mkdir($finalDir, 0755, true);
        }

        // PASS 3: Atomic rename dari temp ke final
        $finalFiles = [];
        foreach ($tempFiles as $name) {
            $tempPath  = $tempDir . '/' . $name;
            $finalPath = $finalDir . '/' . $name;
            if (! rename($tempPath, $finalPath)) {
                $this->cleanupDir($tempDir, $tempFiles);
                $this->cleanupDir($finalDir, $finalFiles);
                return $this->uploadError('Gagal memproses gambar.');
            }
            $finalFiles[] = $name;
        }

        // Bersihkan temp dir
        @rmdir($tempDir);

        return $finalFiles;
    }

    private function uploadError(string $msg): array
    {
        session()->setFlashdata('error', $msg);
        return [];
    }

    private function cleanupDir(string $dir, array $files): void
    {
        foreach ($files as $name) {
            $path = $dir . '/' . $name;
            if (file_exists($path)) {
                @unlink($path);
            }
        }
    }

    private function incomingFormData(): array
    {
        return [
            'category_id' => (int) $this->request->getPost('category_id'),
            'name'        => trim((string) $this->request->getPost('name')),
            'price'       => (int) $this->request->getPost('price'),
            'description' => trim((string) $this->request->getPost('description')),
            'is_active'   => $this->request->getPost('is_active') ? '1' : '0',
        ];
    }

    private function formFromMenu(object $menu): array
    {
        return [
            'category_id' => (string) ($menu->category_id ?? ''),
            'name'        => $menu->name ?? '',
            'price'       => (string) ($menu->price ?? ''),
            'description' => $menu->description ?? '',
            'is_active'   => (string) (($menu->is_active ?? true) ? '1' : '0'),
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
        ?int $menuId = null,
        array $categories = [],
        ?object $menu = null
    ): array {
        $groupModel = new MenuOptionGroupModel();
        $optionGroups = $groupModel->where('is_active', 1)
            ->orderBy('sort_order', 'ASC')
            ->findAll();

        $selectedGroupIds = [];
        if ($menuId) {
            $assignmentModel = new MenuOptionAssignmentModel();
            $selectedGroupIds = $assignmentModel->getGroupIdsForMenu($menuId);
        }

        return [
            'pageTitle'        => $pageTitle,
            'formAction'       => $formAction,
            'formMethod'       => $formMethod,
            'submitLabel'      => $submitLabel,
            'form'             => $form ?: [
                'category_id' => '',
                'name'        => '',
                'price'       => '',
                'description' => '',
                'is_active'   => '1',
            ],
            'validation'       => $validation,
            'isEdit'           => $isEdit,
            'menuId'           => $menuId,
            'categories'       => $categories,
            'menu'             => $menu,
            'optionGroups'     => $optionGroups,
            'selectedGroupIds' => $selectedGroupIds,
        ];
    }

    private function validationMessages(): array
    {
        return [
            'category_id' => [
                'required'      => 'Kategori wajib dipilih.',
                'is_not_unique' => 'Kategori yang dipilih tidak valid.',
            ],
            'name' => [
                'required'   => 'Nama menu wajib diisi.',
                'min_length' => 'Nama menu minimal 2 karakter.',
                'max_length' => 'Nama menu maksimal 100 karakter.',
            ],
            'price' => [
                'required'    => 'Harga wajib diisi.',
                'integer'     => 'Harga harus berupa angka.',
                'greater_than' => 'Harga harus lebih dari 0.',
            ],
            'description' => [
                'max_length' => 'Deskripsi maksimal 2000 karakter.',
            ],
            'is_active' => [
                'required' => 'Status wajib dipilih.',
                'in_list'  => 'Status tidak valid.',
            ],
        ];
    }
}
