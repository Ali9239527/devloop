<?php

namespace App\Repositories\Portfolio;

use App\Models\User;


class PortfolioRepository
{
    private $model;

    public function __construct(user $model)
    {
        $this->model = $model;
    }

    public function all($userName)
    {
        $user=$this->model->where('user_name',$userName)->first();
        if($user)
        {
            return $user;
        }
        else {
            return false;
        }
    }


}
