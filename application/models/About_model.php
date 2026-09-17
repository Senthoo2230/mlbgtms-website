<?php

defined('BASEPATH') or exit('No direct script access allowed');

class About_model extends CI_Model
{
    public function get_counts()
    {
        return $this->db->get('counts')->row();
    }

    public function get_page_data()
    {
        $about = $this->db->where('id', 1)->get('about_us')->row_array();

        return array(
            'about' => $about,
            'intro_paragraphs' => array(
                $about['intro_paragraph_1'],
                $about['intro_paragraph_2'],
                $about['intro_paragraph_3'],
                $about['intro_paragraph_4']
            ),
            'vision' => $about['vision'],
            'mission' => $about['mission'],
            'history' => array(
                $about['history_paragraph_1'],
                $about['history_paragraph_2']
            ),
            'principals' => $this->db
                ->where('is_active', 1)
                ->order_by('display_order', 'ASC')
                ->get('about_principals')
                ->result_array()
        );
    }

    public function get_all_principals()
    {
        return $this->db
            ->order_by('display_order', 'ASC')
            ->order_by('id', 'ASC')
            ->get('about_principals')
            ->result_array();
    }

    public function get_principal($id)
    {
        return $this->db
            ->where('id', (int) $id)
            ->get('about_principals')
            ->row_array();
    }

    public function add_principal($data)
    {
        return $this->db->insert('about_principals', $data);
    }

    public function update_principal($id, $data)
    {
        return $this->db
            ->where('id', (int) $id)
            ->update('about_principals', $data);
    }

    public function delete_principal($id)
    {
        return $this->db
            ->where('id', (int) $id)
            ->delete('about_principals');
    }

    public function update_about_us($id, $data)
    {
        return $this->db
            ->where('id', $id)
            ->update('about_us', $data);
    }
}
