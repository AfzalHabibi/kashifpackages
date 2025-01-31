<?php


class ExtUser extends BaseModel
{
    protected $table = 'external_users'; // Name of the external_users table

    /**
     * Get a user by ID.
     *
     * @param int $id
     * @return array|null
     */
    public function getById($id)
    {
        return $this->GenericFetchOne("SELECT * FROM $this->table WHERE ext_userId = :id", [':id' => $id]);
    }

    /**
     * Get all users.
     *
     * @return array
     */
    public function getAll()
    {
        return $this->GenericFetchAll("SELECT * FROM $this->table ORDER BY ext_userId  DESC");
    }

    /**
     * Get users by user type.
     *
     * @param string $usertype
     * @return array
     */
    public function getByUsertype($usertype)
    {
        return $this->GenericFetchAll("SELECT * FROM $this->table WHERE usertype = :usertype ORDER BY ext_userId  DESC" , [':usertype' => $usertype]);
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
        $query = "UPDATE $this->table SET email = :email, fullName = :fullName, gst = :gst, ntn = :ntn, usertype = :usertype, phone = :phone, address = :address, updated_by = :updated_by WHERE ext_userId = :ext_userId";
        $data[':ext_userId'] = $id;
        $this->executeQuery($query, $data);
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
        $query = "DELETE FROM $this->table WHERE ext_userId = :ext_userId";
        $this->executeQuery($query, [':ext_userId' => $id]);
        return true;
    }
}