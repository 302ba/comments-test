<?php

namespace App\Controllers;

use App\Models\Comment;

class Comments extends BaseController
{
    protected Comment $commentModel;

    public function __construct()
    {
        $this->commentModel = new Comment();
    }

    public function index()
    {
        if (!$this->request->isAJAX()) {
            return view('comments/index', [
                'csrfToken' => \Config\Services::security()->getHash(),
            ]);
        }

        $page    = (int) ($this->request->getGet('page') ?? 1);
        $sortBy  = $this->request->getGet('sort_by') ?? 'id';
        $sortDir = $this->request->getGet('sort_dir') ?? 'desc';

        if (!in_array($sortBy, ['id', 'date'])) {
            $sortBy = 'id';
        }

        $sortDir = strtolower($sortDir) === 'asc' ? 'asc' : 'desc';

        $perPage = 3;
        $offset  = ($page - 1) * $perPage;

        $total    = $this->commentModel->countAllResults();
        $comments = $this->commentModel
            ->orderBy($sortBy, $sortDir)
            ->findAll($perPage, $offset);

        $totalPages = $total > 0 ? (int) ceil($total / $perPage) : 0;

        echo view('comments/list', [
            'comments'    => $comments,
            'page'        => $page,
            'totalPages'  => $totalPages,
            'total'       => $total,
            'sortBy'      => $sortBy,
            'sortDir'     => $sortDir,
        ]);
    }

    public function show($id)
    {
        $comment = $this->commentModel->find($id);

        if (!$comment) {
            return $this->response->setStatusCode(404)->setJSON([
                'success' => false,
                'message' => 'Comment not found',
            ]);
        }

        return $this->response->setJSON($comment);
    }

    public function create()
    {
        if (!$this->request->isAJAX()) {
            return;
        }

        $this->commentModel->skipValidation(false);

        $data = [
            'name' => $this->request->getPost('name') ?? $this->request->getJSON(true)['name'] ?? null,
            'text' => $this->request->getPost('text') ?? $this->request->getJSON(true)['text'] ?? null,
            'date' => date('Y-m-d H:i:s'),
        ];

        if ($this->commentModel->insert($data) === false) {
            $this->response->setStatusCode(422);
            echo json_encode([
                'success' => false,
                'errors'  => $this->commentModel->errors(),
            ]);
            return;
        }

        echo json_encode(['success' => true]);
    }

    public function delete($id)
    {
        if (!$this->request->isAJAX()) {
            return;
        }

        if (!$id || !$this->commentModel->find($id)) {
            $this->response->setStatusCode(404);
            echo json_encode(['success' => false, 'message' => 'Comment not found']);
            return;
        }

        $this->commentModel->delete($id);
        echo json_encode(['success' => true]);
    }
}
