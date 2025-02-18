<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MainCategory extends Model
{
    use SoftDeletes;
    public $incrementing  = FALSE;
    protected $table      = 't_main_category';
    protected $primaryKey = ['main_category_id'];
    protected $fillable   = [
        'main_category_id',
        'main_category_name',
    ];

    public function getAllMainCategories()
    {
        return MainCategory::orderBy('main_category_id', 'asc')->paginate(10);
    }

    public function getInfoByMainCategoryId($main_category_id)
    {
        return MainCategory::where('main_category_id', $main_category_id)->first();

    }

    public function createMainCategory($arr_data)
    {
        try {
            $main_category = new MainCategory([
                'main_category_id' => $this->getNextMainCategoryId(),
                'main_category_name' => $arr_data['main_category_name'] ?? null,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]);
            $main_category->save();
            return $main_category;
        } catch (\Exception $e) {
            // Handle the exception and return an error response
            return ['error' => $e->getMessage()];
        }
    }

    public function updateMainCategory($arr_data)
    {
        try {
            $arr_data['updated_at'] = Carbon::now();
            $main_category = MainCategory::where('main_category_id', $arr_data['main_category_id'])->update($arr_data);
            return $main_category;
        } catch (\Exception $e) {
            // Handle the exception and return an error response
            return ['error' => $e->getMessage()];
        }
    }

    public function deleteMainCategory($main_category_id)
    {
        try {
            return MainCategory::where('main_category_id', $main_category_id)->delete();
        } catch (\Exception $e) {
            // Handle the exception and return an error response
            return ['error' => $e->getMessage()];
        }
    }

    public function getNextMainCategoryId()
    {
        return MainCategory::withTrashed()->max('main_category_id')+1;
    }
}
