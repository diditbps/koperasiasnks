<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class LoanRepayment extends Model
{
    use LogsActivity;

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logAll()->logOnlyDirty()->dontSubmitEmptyLogs();
    }
    protected $fillable = ['loan_id', 'amount', 'due_date', 'paid_date', 'status'];

    public function loan()
    {
        return $this->belongsTo(Loan::class);
    }
}
