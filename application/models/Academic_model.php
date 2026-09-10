<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Academic_model extends CI_Model
{
    public function get_term_exam_data()
    {
        $years = $this->db
            ->select('year')
            ->distinct()
            ->order_by('year', 'DESC')
            ->get('academic_term_exam_results')
            ->result_array();

        $results = $this->db
            ->order_by('year', 'DESC')
            ->order_by('term', 'ASC')
            ->order_by('grade', 'ASC')
            ->order_by('display_order', 'ASC')
            ->get('academic_term_exam_results')
            ->result_array();

        return array(
            'years' => $years,
            'terms' => array('Term 1', 'Term 2', 'Term 3'),
            'results' => $results
        );
    }

    public function get_grades()
    {
        return $this->db
            ->order_by('display_order', 'ASC')
            ->get('grades')
            ->result_array();
    }

    public function get_statistics()
    {
        return $this->db
            ->where('is_active', 1)
            ->order_by('display_order', 'ASC')
            ->get('academic_statistics')
            ->result_array();
    }

    public function get_student_grade_counts($group_name)
    {
        return $this->db
            ->select('grade_label, boys, girls')
            ->where('group_name', $group_name)
            ->where('grade_label !=', 'Total')
            ->order_by('display_order', 'ASC')
            ->get('academic_student_grade_counts')
            ->result_array();
    }

    public function get_ol_achievement_results()
    {
        return $this->db
            ->order_by('year', 'DESC')
            ->order_by('display_order', 'ASC')
            ->get('academic_ol_achievement_results')
            ->result_array();
    }

    public function get_ol_achievement_years()
    {
        return $this->db
            ->select('year')
            ->distinct()
            ->order_by('year', 'DESC')
            ->get('academic_ol_achievement_results')
            ->result_array();
    }

    public function get_best_performers()
    {
        return $this->db
            ->where('is_active', 1)
            ->order_by('year', 'DESC')
            ->order_by('display_order', 'ASC')
            ->get('academic_best_performers')
            ->result_array();
    }

    public function get_scholarship_achievements()
    {
        return $this->db
            ->order_by('year', 'DESC')
            ->order_by('display_order', 'ASC')
            ->get('academic_scholarship_achievements')
            ->result_array();
    }

    public function get_scholarship_achievement_years()
    {
        return $this->db
            ->select('year')
            ->group_by('year')
            ->order_by('year', 'DESC')
            ->get('academic_scholarship_achievements')
            ->result_array();
    }

    public function get_scholarship_best_performers()
    {
        return $this->db
            ->select('year, name, marks')
            ->order_by('year', 'DESC')
            ->order_by('marks', 'DESC')
            ->get('scholarship_best_perform')
            ->result_array();
    }

    public function get_scholarship_best_performer_years()
    {
        return $this->db
            ->select('year')
            ->group_by('year')
            ->order_by('year', 'DESC')
            ->get('scholarship_best_perform')
            ->result_array();
    }
}
