<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminte\Support\Facades\Storage;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'phone_number',
        'password',
        'user_type',
        'campus_id',
        'registration_number',
        'is_active',
        'profile_picture',
        'email_verified_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    /**
     * Get the user's full name.
     */
    public function getFullNameAttribute(): string
    {
        return "{$this->first_name} {$this->last_name}";
    }

    /**
     * Get the campus that the user belongs to.
     */
    public function campus(): BelongsTo
    {
        return $this->belongsTo(Campus::class);
    }


    public function getProfilePictureUrlAttribute()
    {
        if ($this->profile_picture && Storage::disk('public')->exists($this->profile_picture)) {
            return Storage::url($this->profile_picture);
        }
        return null;
    }

    /**
     * Get the orders for the user.
     */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Get the campus assignments for the user.
     */
    public function campusAssignments(): HasMany
    {
        return $this->hasMany(CampusAssignment::class);
    }

    /**
     * Get the orders approved by the user.
     */
    public function approvedOrders(): HasMany
    {
        return $this->hasMany(Order::class, 'approved_by');
    }

    /**
     * Get the orders delivered by the user.
     */
    public function deliveredOrders(): HasMany
    {
        return $this->hasMany(Order::class, 'delivered_by');
    }

    /**
     * Get the order items picked by the user.
     */
    public function pickedItems(): HasMany
    {
        return $this->hasMany(OrderItem::class, 'picked_by');
    }

    /**
     * Get the payments received by the user.
     */
    public function receivedPayments(): HasMany
    {
        return $this->hasMany(Payment::class, 'received_by');
    }

    /**
     * Get the stock movements performed by the user.
     */
    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class, 'performed_by');
    }

    /**
     * Check if the user's email is verified.
     * FIXED: This method must exist for MustVerifyEmail interface
     */
    public function hasVerifiedEmail()
    {
        return !is_null($this->email_verified_at);
    }

    /**
     * Mark the user's email as verified.
     */
    public function markEmailAsVerified()
    {
        return $this->forceFill([
            'email_verified_at' => $this->freshTimestamp(),
        ])->save();
    }

    /**
     * Send the email verification notification.
     */
    public function sendEmailVerificationNotification()
    {
        $this->notify(new \Illuminate\Auth\Notifications\VerifyEmail);
    }

    /**
     * Get the email address that should be used for verification.
     */
    public function getEmailForVerification()
    {
        return $this->email;
    }

    /**
     * Get the user's role for display.
     */
    public function getRoleDisplayAttribute(): string
    {
        $roles = [
            'student' => 'Student',
            'associate' => 'Associate',
            'stem' => 'STEM Representative',
            'cmf' => 'CMF Representative',
            'tatua_staff' => 'TATUA Staff',
            'bookstalls_staff' => 'Bookstalls Staff',
            'admin' => 'Administrator',
            'super_admin' => 'Super Administrator',
        ];

        return $roles[$this->user_type] ?? ucfirst($this->user_type);
    }
}
