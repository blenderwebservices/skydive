<?php

namespace App;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Log;

class Booking extends Model
{
    use SoftDeletes;
    protected $table = 'booking';


    protected $fillable = [
        'code',
        'jump_date',
        'jump_time',
        'budget',
        'follow_date',
        'comments',
        'comments_usr',
        'is_confirmed',
        'dropzone_id',
        'seller_id',
        'is_pending',
        'is_pending_date',
        'org_name',
        'org_phone',
        'org_email',
        'promo_id',
    ];

    protected $dates = ['deleted_at', 'jump_date'];

    public function dropzone()
    {
        return $this->belongsTo('App\Dropzone');
    }

    public function payments()
    {
        return $this->hasMany('App\Payment');
    }

    public function seller()
    {
        return $this->belongsTo('App\User', 'seller_id');
    }

    public function customers()
    {
        return $this->belongsToMany('App\Customer')
            ->withTimestamps()
            ->withPivot('jump_id', 'multimedia_id', 'is_leader', 'has_confirmed', 'has_jumped', 'has_deposit', 'has_price', 'clave_promo', 'clave_budget');
    }

    public function promotion()
    {
        return $this->belongsTo('App\Promotion', 'promo_id');
    }

    public function getLeader()
    {
        foreach ($this->customers as $c) {
            if ($c->pivot->is_leader) {
                return $c;
            }
        }
    }

    public function getChildReferrals()
    {
        $children = [];

        $referrals = $this->getReferrals();
        if (count($referrals) === 0) {
            return $children;
        }

        foreach ($referrals as $ref) {
            $childRef = Booking::find($ref->taken_booking_id);

            if ($childRef != null) {
                array_push(
                    $children,
                    (object)array(
                        'organizer' => $childRef->org_name,
                        'code' => $childRef->code,
                        'id' => $childRef->id
                    )
                );
            }
        }

        return $children;
    }

    public function getReferrals()
    {
        return Referral::where('referredBy_id', $this->id)->where('is_confirmed', true)->get();
    }

    public function getReferralsTotal()
    {
        $ref = Referral::where('referredBy_id', $this->id)->where('is_confirmed', true)->get();
        if ($ref->count() == 0) {
            return 0;
        } else {
            $count = 0;
            foreach ($ref as $r) {
                $count += $r->amount;
            }
            return $count;
        }
    }

    public function getParentBooking()
    {
        if ($this->getReferralBySon() != null) {
            return Booking::find($this->getReferralBySon()->referredBy_id);
        } else {
            return null;
        }
    }
    public function getReferralBySon()
    {
        $parent = Referral::where('taken_booking_id', $this->id)->first();
        if ($parent != null) {
            return $parent;
        } else {
            return null;
        }
    }

    public function getReferralByParent()
    {
        $parent = Referral::where('referredBy_id', $this->id)->first();
        if ($parent != null) {
            return $parent;
        } else {
            return null;
        }
    }
    public function isReferral()
    {
        return Referral::where('taken_booking_id', $this->id)->first();
    }

    public function getJump()
    {
        $jump = Jump::find($this->getLeader()->pivot->jump_id);
        return $jump;
    }

    public function getDepositTotal()
    {
        // Adds default deposit of $1000
        $deposit = ($this->getJump()->desired_deposit != 0) ? $this->getJump()->desired_deposit : 1000;
        $qty = $this->customers->count();

        if ($qty > 1) {
            return $qty * $deposit;
        } else {
            return $deposit;
        }
    }

    public function getReservationTotal()
    {
        $price = $this->getJump()->desired_price;
        $total = 0;
        foreach ($this->customers as $c) {
            if ($c->pivot->has_price) {
                $total += intval($c->pivot->has_price);
            } else {
                $total += $price;
            }
        }
        return $total;
    }

    public function getReservationDiff()
    {
        return $this->getReservationTotal() - $this->getPaymentsTotal();
    }

    public function getDesiredTotal()
    {
        return $this->getJump()->desired_price * $this->customers()->count();
    }

    public function getReceiptTaxesDiff()
    {
        $diffArray = [];

        foreach ($this->payments as $payment) {
            $diff = $payment->receipt_amount - $payment->amount;
            if ($diff > 0) {
                array_push($diffArray, (object)array('concept' => 'Cargo Financiero | ' . $payment->concept, 'amount' => $diff));
            }
        }

        return $diffArray;
    }


    public function getPayments()
    {
        return Payment::where('booking_id', $this->id)->get();
    }

    public function getPaymentsFilter()
    {
        $payments = Payment::where('booking_id', $this->id)
            ->where('type', '!=', 'INVITACION')->get();
        $counter = 0;
        foreach ($payments as $p) {
            if ($p->is_verified == true) {
                $counter += $p->amount;
            }
        }
        return $counter;
    }

    public function getPaymentsInvite()
    {
        $payments = Payment::where('booking_id', $this->id)
            ->where('type', 'LIKE', 'INVITACION')->get();
        return $payments;
    }
    public function getPaymentsInviteTotal()
    {
        $payments = Payment::where('booking_id', $this->id)
            ->where('type', 'LIKE', 'INVITACION')->get();
        $counter = 0;
        foreach ($payments as $p) {
            if ($p->is_verified == true) {
                $counter += $p->amount;
            }
        }
        return $counter;
    }

    public function getPaymentsInviteRedemtion()
    {
        $payments = Payment::where('booking_id', $this->id)
            ->where('type', 'LIKE', 'REDENCION')->get();
        return $payments;
    }
    public function getPaymentsInviteRedemtionTotal()
    {
        $payments = Payment::where('booking_id', $this->id)
            ->where('type', 'LIKE', 'REDENCION')->get();
        $counter = 0;
        foreach ($payments as $p) {
            if ($p->is_verified == true) {
                $counter += $p->amount;
            }
        }
        return $counter;
    }

    public function getPaymentsTotalReceipt()
    {
        $payments = Payment::where('booking_id', $this->id)->get();
        $counter = 0;
        foreach ($payments as $p) {
            if ($p->is_verified == true) {
                $counter += $p->receipt_amount;
            }
        }
        return $counter;
    }

    public function getPaymentsTotal()
    {
        $payments = Payment::where('booking_id', $this->id)->get();
        $counter = 0;
        foreach ($payments as $p) {
            if ($p->is_verified == true) {
                $counter += $p->amount;
            }
        }
        return $counter;
    }

    public function getPromoCodes()
    {
        $string = '';
        foreach ($this->customers as $c) {
            $string .= $c->pivot->clave_promo . ' ';
        }
        return $string;
    }

    public function calculoPagarAhora()
    {
        if (Carbon::now() <= $this->jump_date->subDays(4)) {
            if (($this->getDesiredTotal() - $this->getPaymentsFilter()) < $this->getReservationDiff()) {
                return $this->getDesiredTotal() - $this->getPaymentsFilter();
            } else {
                return 0;
            }
        } else {
            return 0;
        }
    }

    public function deleteReferrals()
    {
        if ($this->getReferrals()->count() > 0) {
            foreach ($this->getReferrals() as $ref) {
                $ref->delete();
            }
            $payments = Payment::where('booking_id', $this->id)->where('type', '=', 'INVITACION')->get();
            foreach ($payments as $pay) {
                $pay->delete();
            }
        }
    }

    public function updateCustomersPrice($newPrice)
    {
        foreach ($this->customers as $c) {
            $c->pivot->has_price = $newPrice;
            $c->update();
            $this->update();
        }
    }

    public function hasDeposit()
    {
        return ($this->getPaymentsTotal() != 0) ? true : false;
    }
    
    public function getDepositOrFullAmount()
    {
        return ($this->hasDeposit()) ? $this->getDepositTotal() : $this->getReservationDiff();
    }

    public function getDepositExistingWithoutExtraFee()
    {
        $jump = $this->getJump();
        $qty = $this->customers->count();
        $online_deposit = ($jump->online_deposit != 0) ? $jump->online_deposit : 1000;

        return intval($qty * $online_deposit);
    }

    public function getReservationDiffExistingWithoutExtraFee()
    {
        return intval(round($this->getReservationTotal() - $this->getPaymentsTotal()));
    }

    public function getDepositTotalExisting()
    {
        $jump = $this->getJump();
        $qty = $this->customers->count();
        $online_deposit = ($jump->online_deposit != 0) ? $jump->online_deposit : 1000;

        switch ($jump->type) {
            case 'T-JUMP':
                return intval(($qty * $online_deposit) * 1.05);
                break;
            default:
                return intval($qty * $online_deposit);
        }
    }

    public function getReservationTotalExisting()
    {
        $jump = $this->getJump();
        $qty = $this->customers->count();
        $price = $jump->desired_price;

        $total = 0;
        foreach ($this->customers as $c) {
            if ($c->pivot->has_price) {
                $total += intval($c->pivot->has_price);
            } else {
                $total += $price;
            }
        }
        switch ($jump->type) {
            case 'T-JUMP':
                return intval(round(($total) * 1.05));
                break;
            default:
                return $total;
        }
    }

    public function getReservationDiffExisting()
    {
        $jump = $this->getJump();

        switch ($jump->type) {
            case 'T-JUMP':
                return intval(round(($this->getReservationTotal() - $this->getPaymentsTotal()) * 1.05));
            default:
                return intval(round($this->getReservationTotal() - $this->getPaymentsTotal()));
        }
    }

    public function canBeModified()
    {
        if ($this->customers_jumped == true) {
            return false;
        }
        return true;
    }

    public function getReservationTotalExistingMSI()
    {
        $jump = $this->getJump();
        $qty = $this->customers->count();
        $price = $jump->msi_price;

        $total = 0;

        foreach ($this->customers as $c) {
            $total += $price;
        }

        switch ($jump->type) {
            case 'T-JUMP':
                return intval(round(($total)));
                break;
            default:
                return $total;
        }
    }

    public function getDepositIndividualExisting()
    {
        $jump = $this->getJump();
        $online_deposit = ($jump->online_deposit != 0) ? $jump->online_deposit : 1000;

        switch ($jump->type) {
            case 'T-JUMP':
                return intval($online_deposit * 1.05);
                break;
            default:
                return intval($online_deposit);
        }
    }

    public function getTotalIndividualExistingMSI()
    {
        return $this->getJump()->msi_price;
    }

    public function hasAmountBelowOpenPayLimit()
    {
        return ($this->getReservationTotalExistingMSI() < 10000) ? true : false;
    }
}
