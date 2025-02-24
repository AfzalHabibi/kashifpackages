<?php

class User extends BaseModel
{
    protected $table = 'users'; // Name of the users table

    /**
     * Find a user by username.
     *
     * @param string $username
     * @return array|null
     */
    public function findByUsername($username)
    {
        return $this->GenericFetchOne("SELECT * FROM $this->table WHERE user_name = ?", [$username]);
    }

    /**
     * Get a user by ID.
     *
     * @param int $id
     * @return array|null
     */
    public function getById($id)
    {
        return $this->GenericFetchOne("SELECT * FROM $this->table WHERE user_id = ?", [$id]);
    }

    /**
     * Get all users.
     *
     * @return array
     */
    public function getAll()
    {
        return $this->GenericFetchAll("SELECT * FROM $this->table");
    }

    /**
     * Create a new user.
     *
     * @param array $data
     * @return string
     */
    public function create($data)
    {
        return $this->GenericInsertMethod($this->table, $data);
    }

    /**
     * Update a user.
     *
     * @param int $id
     * @param array $data
     * @return bool
     */
    public function update($id, $data)
    {
        $query = "
            UPDATE $this->table SET 
                email = ?, 
                password = ?, 
                user_name = ?, 
                role_id = ?, 
                active = ?, 
                updated_by = ? 
            WHERE user_id = ?
        ";
        $params = [
            $data['email'],
            $data['password'],
            $data['user_name'],
            $data['role_id'],
            $data['active'],
            $data['updated_by'],
            $id,
        ];
        $this->executeQuery($query, $params);
        return true;
    }

    /**
     * Update last login date for a user.
     *
     * @param int $id
     * @param string $date
     * @return bool
     */
    public function updateLastLogin($id, $date)
    {
        $query = "UPDATE $this->table SET last_login_date = ? WHERE user_id = ?";
        $this->executeQuery($query, [$date, $id]);
        return true;
    }

    /**
     * Delete a user.
     *
     * @param int $id
     * @return bool
     */
    public function delete($id)
    {
        $this->executeQuery("DELETE FROM $this->table WHERE user_id = ?", [$id]);
        return true;
    }

    /**
     * Get paginated users.
     *
     * @param int $limit
     * @param int $offset
     * @return array
     */
    public function getPaginated($limit, $offset)
    {
        $limit = (int)$limit;
        $offset = (int)$offset;
        return $this->GenericFetchAll("SELECT * FROM users LIMIT $limit OFFSET $offset");
    }

    /**
     * Get total user count.
     *
     * @return int
     */
    public function getTotalCount()
    {
        $result = $this->GenericFetchOne("SELECT COUNT(*) as count FROM users");
        return $result['count'];
    }

    // Record login history and return the inserted ID
    public function recordLogin($user_id, $ip_address, $user_agent)
    {
        $data = [
            'user_id' => $user_id,
            'ip_address' => $ip_address,
            'user_agent' => $user_agent
        ];
        return $this->GenericInsertMethod('login_history', $data);
    }

    // Update logout time
    public function recordLogout($login_history_id)
    {
        $data = ['logout_time' => date('Y-m-d H:i:s')];
        $where = "id = :id";
        $params = ['id' => $login_history_id];
        $this->GenericUpdateMthod('login_history', $data, $where, $params);
        return true;
    }

    public function getLoginHistory($user_id) {
        return $this->GenericFetchAll("SELECT * FROM login_history WHERE user_id = ? ORDER BY login_time DESC", [$user_id]);
    }
}





