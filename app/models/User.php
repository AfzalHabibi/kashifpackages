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
    public function updateLastLogin($id, $data)
    {
        $query = "
            UPDATE $this->table SET 
                last_login_date = ?
            WHERE user_id = ?
        ";
        $params = [
            $data['last_login_date'],
            $id,
        ];
        $this->executeQuery($query, $params);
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
        // Ensure values are integers to prevent SQL injection
        $limit = (int)$limit;
        $offset = (int)$offset;

        // Concatenate directly into the query
        return $this->GenericFetchAll(
            "SELECT * FROM users ORDER BY user_id DESC LIMIT $limit OFFSET $offset"
        );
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
}