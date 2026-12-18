<?php

namespace Admin;

class Comment extends Admin
{
    public function index()
    {

        $unseenComments = $this->db
            ->select("SELECT * FROM comments WHERE status = 'unseen'")
            ->fetchAll();

        foreach ($unseenComments as $comment) {
            if ($comment['status'] === 'unseen') {
                $this->db->update('comments', $comment['id'], ['status'], ['seen']);
            }
        }

        $comments = $this->db
            ->select('SELECT c.*, u.username, p.title post_title 
                FROM comments c
                JOIN users u ON c.user_id = u.id
                JOIN posts p on c.post_id = p.id
                ORDER BY id DESC')
            ->fetchAll();

        $this->template(
            'admin.comments.index',
            compact('unseenComments', 'comments')
        );
    }

    public function changeStatus(int $id)
    {
        $commment = $this->db
            ->select("SELECT * FROM comments WHERE id = ?", [$id])
            ->fetch();

        if (!$commment) {
            $this->redirectBack();
        }

        if ($commment['status'] === 'seen') {
            $this->db->update('comments', $id, ['status'], ['approved']);
        } elseif ($commment['status'] === 'approved') {
            $this->db->update('comments', $id, ['status'], ['seen']);
        }

        $this->redirectBack();
    }
}
