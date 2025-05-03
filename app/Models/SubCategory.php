<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SubCategory extends Model
{
    use SoftDeletes;
    public $incrementing  = FALSE;
    protected $table      = 't_sub_category';
    protected $primaryKey = ['sub_category_id'];
    protected $fillable   = [
        'sub_category_id',
        'main_category_id',
        'sub_category_name',
    ];

    public function getAllSubCategories()
    {
        return SubCategory::orderBy('sub_category_id', 'asc');
    }

    public function getAllSubCategoriesByMain($main_category_id)
    {
        return SubCategory::where('main_category_id', $main_category_id)->orderBy('sub_category_id', 'asc');
    }

    public function getInfoBySubCategoryId($sub_category_id)
    {
        return SubCategory::where('sub_category_id', $sub_category_id)->first();

    }

    public function createSubCategory($arr_data)
    {
        try {
            $sub_category = new SubCategory([
                'sub_category_id' => $this->getNextSubCategoryId(),
                'main_category_id' => $arr_data['main_category_id'],
                'sub_category_name' => $arr_data['sub_category_name'] ?? null,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]);
            $sub_category->save();
            return $sub_category;
        } catch (\Exception $e) {
            // Handle the exception and return an error response
            return ['error' => $e->getMessage()];
        }
    }

    public function updateSubCategory($arr_data)
    {
        try {
            $arr_data['updated_at'] = Carbon::now();
            $sub_category = SubCategory::where('sub_category_id', $arr_data['sub_category_id'])->update($arr_data);
            return $sub_category;
        } catch (\Exception $e) {
            // Handle the exception and return an error response
            return ['error' => $e->getMessage()];
        }
    }

    public function deleteSubCategory($sub_category_id)
    {
        try {
            return SubCategory::where('sub_category_id', $sub_category_id)->delete();
        } catch (\Exception $e) {
            // Handle the exception and return an error response
            return ['error' => $e->getMessage()];
        }
    }

    public function getNextSubCategoryId()
    {
        return SubCategory::withTrashed()->max('sub_category_id')+1;
    }
}