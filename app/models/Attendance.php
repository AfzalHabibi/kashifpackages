<?php

class Attendance extends BaseModel
{
    protected $table = 'attendance';

    public function getAll()
    {
        return $this->GenericFetchAll("SELECT * FROM $this->table");
    }

    public function getById($id)
    {
        return $this->GenericFetchOne("SELECT * FROM $this->table WHERE id = ?", [$id]);
    }

    public function create($data)
    {
        return $this->GenericInsertMethod($this->table, $data);
    }

    public function update($id, $data)
    {
        $where = "id = :id";
        $params = ['id' => $id];

        $this->GenericUpdateMthod($this->table, $data, $where, $params);

        return true;
    }

    public function delete($id)
    {
        $this->executeQuery("DELETE FROM $this->table WHERE id = ?", [$id]);
        return true;
    }

    public function getPaginated($limit, $offset)
    {
        $limit = (int)$limit;
        $offset = (int)$offset;

        return $this->GenericFetchAll(
            "SELECT * FROM $this->table ORDER BY date DESC LIMIT $limit OFFSET $offset"
        );
    }

    public function getTotalCount()
    {
        $result = $this->GenericFetchOne("SELECT COUNT(*) as count FROM $this->table");
        return $result['count'];
    }

    public function getReport($employeeId, $startDate, $endDate)
    {
        $query = "SELECT * FROM $this->table WHERE 1=1";
        $params = [];

        if ($employeeId) {
            $query .= " AND employee_id = :employee_id";
            $params['employee_id'] = $employeeId;
        }

        if ($startDate) {
            $query .= " AND date >= :start_date";
            $params['start_date'] = $startDate;
        }

        if ($endDate) {
            $query .= " AND date <= :end_date";
            $params['end_date'] = $endDate;
        }

        return $this->GenericFetchAll($query, $params);
    }

    public function getAttendanceForWeek($startDate, $endDate)
    {
        $query = "SELECT * FROM attendance WHERE date BETWEEN :start_date AND :end_date ORDER BY date DESC";
        $params = [
            ':start_date' => $startDate,
            ':end_date' => $endDate
        ];

        $records = $this->GenericFetchAll($query, $params);

        $attendanceRecords = [];
        foreach ($records as $record) {
            $attendanceRecords[$record['employee_id']][$record['date']][] = $record;
        }

        return $attendanceRecords;
    }
}
