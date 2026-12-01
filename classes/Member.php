<?php

class Member
{
    private $id;
    private $name;
    private $email;
    private $membershipNumber;

    public function __construct($id, $name, $email, $membershipNumber)
    {
        $this->id = $id;
        $this->name = $name;
        $this->email = $email;
        $this->membershipNumber = $membershipNumber;
    }

    // Getters
    public function getId()
    {
        return $this->id;
    }

    public function getName()
    {
        return $this->name;
    }

    public function getEmail()
    {
        return $this->email;
    }

    public function getMembershipNumber()
    {
        return $this->membershipNumber;
    }

    // Setters
    public function setName($name)
    {
        $this->name = $name;
    }

    public function setEmail($email)
    {
        $this->email = $email;
    }

    // Regular members can borrow 2 books
    public function getBorrowLimit()
    {
        return 2;
    }

    public function getMemberType()
    {
        return "Regular";
    }
}
