<?php

require_once __DIR__ . "/Member.php";

class PremiumMember extends Member
{
    public function getBorrowLimit()
    {
        return 5;
    }

    public function getMemberType()
    {
        return "Premium";
    }
}
