<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use CodeIgniter\Exceptions\PageNotFoundException;
use App\Models\CafeTableModel;
use App\Models\AreaModel;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;
use chillerlan\QRCode\Output\QRMarkupSVG;
use chillerlan\QRCode\Output\QRGdImagePNG;
use chillerlan\QRCode\Common\EccLevel;

class Tables extends BaseController
{
    private const CREATE_RULES = [
        'table_name' => 'required|max_length[20]',
        'area_id'    => 'required|is_not_unique[areas.id]',
        'is_active'  => 'required|in_list[0,1]',
    ];

    private function requireRead(): ?\CodeIgniter\HTTP\RedirectResponse
    {
        if (!has_permission('tables', 'read')) {
            return redirect()->to('/dashboard')->with('error', 'Anda tidak memiliki akses ke halaman tersebut');
        }
        return null;
    }

    private function requireWrite(): ?\CodeIgniter\HTTP\RedirectResponse
    {
        if (!has_permission('tables', 'write')) {
            return redirect()->to('/dashboard')->with('error', 'Anda tidak memiliki akses untuk melakukan tindakan tersebut');
        }
        return null;
    }

    public function index()
    {
        if ($redirect = $this->requireRead()) return $redirect;
        $tableModel = new CafeTableModel();
        $areaModel  = new AreaModel();

        $search = trim((string) $this->request->getGet('search'));
        $areaId = $this->request->getGet('area_id');
        $status = $this->request->getGet('status');

        $tableModel->select('tables.*, areas.name as area_name')
            ->join('areas', 'areas.id = tables.area_id');

        if ($search !== '') {
            $tableModel->like('tables.table_name', $search);
        }

        if ($areaId !== null && $areaId !== '') {
            $tableModel->where('tables.area_id', $areaId);
        }

        if ($status !== null && $status !== '') {
            $tableModel->where('tables.is_active', $status);
        }

        $tables = $tableModel->orderBy('tables.created_at', 'DESC')->findAll();
        $areas  = $areaModel->where('is_active', true)->findAll();

        if ($this->request->isAJAX()) {
            return view('Admin/Tables/_table_rows', ['tables' => $tables]);
        }

        return view('Admin/Tables/index', [
            'pageTitle' => 'Table Management',
            'tables'    => $tables,
            'areas'     => $areas,
            'search'    => $search,
            'areaId'    => $areaId,
            'status'    => $status,
        ]);
    }

    public function create()
    {
        if ($redirect = $this->requireWrite()) return $redirect;
        $areaModel = new AreaModel();
        $areas = $areaModel->where('is_active', true)->findAll();

        return view('Admin/Tables/create', $this->formViewData(
            'Create Table',
            '/admin/tables',
            'post',
            'Simpan Table',
            [],
            null,
            false,
            null,
            $areas
        ));
    }

    public function store()
    {
        if ($redirect = $this->requireWrite()) return $redirect;
        $form = $this->incomingFormData();

        if (! $this->validate(self::CREATE_RULES, $this->validationMessages())) {
            $areaModel = new AreaModel();
            $areas = $areaModel->where('is_active', true)->findAll();

            return view('Admin/Tables/create', $this->formViewData(
                'Create Table',
                '/admin/tables',
                'post',
                'Simpan Table',
                $form,
                $this->validator,
                false,
                null,
                $areas
            ));
        }

        $tableModel = new CafeTableModel();
        $tableModel->insert($form);

        return redirect()->to('/admin/tables')->with('success', 'Meja baru berhasil dibuat');
    }

    public function edit(int $id)
    {
        if ($redirect = $this->requireWrite()) return $redirect;
        $tableModel = new CafeTableModel();
        $table = $tableModel->find($id);

        if (! $table) {
            throw new PageNotFoundException('Meja tidak ditemukan');
        }

        $areaModel = new AreaModel();
        $areas = $areaModel->where('is_active', true)->findAll();

        return view('Admin/Tables/edit', $this->formViewData(
            'Edit Table',
            '/admin/tables/' . $id,
            'put',
            'Update Table',
            $this->formFromTable($table),
            null,
            true,
            $id,
            $areas
        ));
    }

    public function update(int $id)
    {
        if ($redirect = $this->requireWrite()) return $redirect;
        $tableModel = new CafeTableModel();
        $table = $tableModel->find($id);

        if (! $table) {
            throw new PageNotFoundException('Meja tidak ditemukan');
        }

        $form = $this->incomingFormData();

        $rules = [
            'table_name' => 'required|max_length[20]',
            'area_id'    => 'required|is_not_unique[areas.id]',
            'is_active'  => 'required|in_list[0,1]',
        ];

        if (! $this->validate($rules, $this->validationMessages())) {
            $areaModel = new AreaModel();
            $areas = $areaModel->where('is_active', true)->findAll();

            return view('Admin/Tables/edit', $this->formViewData(
                'Edit Table',
                '/admin/tables/' . $id,
                'put',
                'Update Table',
                $form,
                $this->validator,
                true,
                $id,
                $areas
            ));
        }

        $tableModel->update($id, $form);

        return redirect()->to('/admin/tables')->with('success', 'Meja berhasil diperbarui');
    }

    public function qr(int $id)
    {
        if ($redirect = $this->requireRead()) return $redirect;
        $tableModel = new CafeTableModel();

        $table = $tableModel->select('tables.*, areas.name as area_name')
            ->join('areas', 'areas.id = tables.area_id')
            ->find($id);

        if (! $table) {
            throw new PageNotFoundException('Meja tidak ditemukan');
        }

        $url = base_url('order/' . $table->token);

        $options = new QROptions([
            'outputInterface' => QRMarkupSVG::class,
            'outputBase64'    => false,
            'svgAddXmlHeader' => false,
            'eccLevel'        => EccLevel::L,
            'scale'           => 8,
        ]);

        $qrcode = new QRCode($options);
        $qrSvg = $qrcode->render($url);

        return view('Admin/Tables/qr', [
            'pageTitle' => 'QR Code - ' . $table->table_name,
            'table'     => $table,
            'url'       => $url,
            'qrSvg'     => $qrSvg,
        ]);
    }

    public function qrDownload(int $id)
    {
        if ($redirect = $this->requireRead()) return $redirect;
        $tableModel = new CafeTableModel();

        $table = $tableModel->select('tables.*, areas.name as area_name')
            ->join('areas', 'areas.id = tables.area_id')
            ->find($id);

        if (! $table) {
            throw new PageNotFoundException('Meja tidak ditemukan');
        }

        $url = base_url('order/' . $table->token);

        $options = new QROptions([
            'outputInterface' => QRGdImagePNG::class,
            'outputBase64'    => false,
            'eccLevel'        => EccLevel::L,
            'scale'           => 12,
        ]);

        $qrcode = new QRCode($options);
        $qrPng = $qrcode->render($url);

        $qrImg = imagecreatefromstring($qrPng);
        $qrW = imagesx($qrImg);
        $qrH = imagesy($qrImg);

        $padX = 60;
        $padY = 40;
        $textHeight = 90;
        $canvasW = $qrW + $padX * 2;
        $canvasH = $qrH + $padY * 2 + $textHeight;

        $canvas = imagecreatetruecolor($canvasW, $canvasH);
        $white = imagecolorallocate($canvas, 255, 255, 255);
        $black = imagecolorallocate($canvas, 0, 0, 0);
        $gray  = imagecolorallocate($canvas, 100, 100, 100);

        imagefill($canvas, 0, 0, $white);

        imagecopy($canvas, $qrImg, $padX, $padY, 0, 0, $qrW, $qrH);

        $fontPath = '/System/Library/Fonts/Supplemental/Arial.ttf';
        $label = $table->table_name;
        $subLabel = 'Area: ' . $table->area_name;

        $box = imagettfbbox(26, 0, $fontPath, $label);
        $labelX = (int) (($canvasW - ($box[2] - $box[0])) / 2);
        imagettftext($canvas, 26, 0, $labelX, $qrH + $padY + 50, $black, $fontPath, $label);

        $box2 = imagettfbbox(16, 0, $fontPath, $subLabel);
        $subX = (int) (($canvasW - ($box2[2] - $box2[0])) / 2);
        imagettftext($canvas, 16, 0, $subX, $qrH + $padY + 80, $gray, $fontPath, $subLabel);

        imagedestroy($qrImg);

        ob_start();
        imagepng($canvas);
        $pngData = ob_get_clean();

        $filename = 'qr-' . str_replace(' ', '-', $table->table_name) . '.png';

        return $this->response
            ->setHeader('Content-Type', 'image/png')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setBody($pngData);
    }

    public function delete(int $id)
    {
        if ($redirect = $this->requireWrite()) return $redirect;
        $tableModel = new CafeTableModel();

        if (! $tableModel->find($id)) {
            throw new PageNotFoundException('Meja tidak ditemukan');
        }

        $tableModel->delete($id);

        return redirect()->to('/admin/tables')->with('success', 'Meja berhasil dihapus');
    }

    private function incomingFormData(): array
    {
        return [
            'table_name' => trim((string) $this->request->getPost('table_name')),
            'area_id'    => (int) $this->request->getPost('area_id'),
            'is_active'  => $this->request->getPost('is_active') ? '1' : '0',
        ];
    }

    private function formFromTable(object $table): array
    {
        return [
            'table_name' => $table->table_name ?? '',
            'area_id'    => (string) ($table->area_id ?? ''),
            'is_active'  => (string) (($table->is_active ?? true) ? '1' : '0'),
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
        ?int $tableId = null,
        array $areas = []
    ): array {
        return [
            'pageTitle'   => $pageTitle,
            'formAction'  => $formAction,
            'formMethod'  => $formMethod,
            'submitLabel' => $submitLabel,
            'form'        => $form ?: [
                'table_name' => '',
                'area_id'    => '',
                'is_active'  => '1',
            ],
            'validation'  => $validation,
            'isEdit'      => $isEdit,
            'tableId'     => $tableId,
            'areas'       => $areas,
        ];
    }

    private function validationMessages(): array
    {
        return [
            'table_name' => [
                'required'   => 'Nama meja wajib diisi.',
                'max_length' => 'Nama meja maksimal 20 karakter.',
            ],
            'area_id' => [
                'required'      => 'Area wajib dipilih.',
                'is_not_unique' => 'Area yang dipilih tidak valid.',
            ],
            'is_active' => [
                'required' => 'Status wajib dipilih.',
                'in_list'  => 'Status tidak valid.',
            ],
        ];
    }
}
