<?php

namespace App\Models;

use App\Models\Concerns\BelongsToUser;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\SoftDeletes;

class Activity extends Model
{
    use BelongsToUser; // har user ko sirf apna log dikhega

    const UPDATED_AT = null; // log sirf banta hai, badalta nahi

    protected $fillable = [
        'user_id', 'action', 'subject_type', 'subject_id',
        'description', 'properties', 'ip_address',
    ];

    protected $casts = ['properties' => 'array'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Ek log entry likhta hai.
     */
    public static function log(
        string $action,
        ?Model $subject = null,
        array $properties = [],
        ?string $description = null,
        ?int $userId = null
    ): void {
        $userId ??= auth()->id();

        // Seeder / tinker (bina login) me log nahi likhna
        if (! $userId) {
            return;
        }

        if ($description === null && $subject) {
            $verbs = [
                'created'       => 'created',
                'updated'       => 'updated',
                'deleted'       => in_array(SoftDeletes::class, class_uses_recursive($subject))
                                    ? 'moved to trash' : 'deleted',
                'restored'      => 'restored',
                'force_deleted' => 'permanently deleted',
            ];

            $description = class_basename($subject) . ' "' . $subject->activityLabel() . '" '
                . ($verbs[$action] ?? $action);
        }

        static::create([
            'user_id'      => $userId,
            'action'       => $action,
            'subject_type' => $subject ? get_class($subject) : null,
            'subject_id'   => $subject?->getKey(),
            'description'  => $description ?? $action,
            'properties'   => $properties ?: null,
            'ip_address'   => request()->ip(),
        ]);
    }

    public const STYLES = [
        'created'                  => ['bi-plus-circle-fill', 'success'],
        'updated'                  => ['bi-pencil-fill', 'primary'],
        'deleted'                  => ['bi-trash3-fill', 'warning'],
        'restored'                 => ['bi-arrow-counterclockwise', 'info'],
        'force_deleted'            => ['bi-x-octagon-fill', 'danger'],
        'auth.login'               => ['bi-box-arrow-in-right', 'secondary'],
        'auth.logout'              => ['bi-box-arrow-left', 'secondary'],
        'auth.registered'          => ['bi-person-plus-fill', 'success'],
        'auth.failed'              => ['bi-shield-exclamation', 'danger'],
        'auth.verified'            => ['bi-patch-check-fill', 'success'],
        'auth.password_reset'      => ['bi-key-fill', 'warning'],
        'profile.updated'          => ['bi-person-gear', 'primary'],
        'profile.password_changed' => ['bi-shield-lock-fill', 'warning'],
        'user.updated' => ['bi-person-gear', 'primary'],
        'user.deleted' => ['bi-person-x-fill', 'danger'],
        'user.created' => ['bi-person-plus-fill', 'success'],
        'auth.2fa_failed'   => ['bi-shield-exclamation', 'danger'],
        'profile.two_factor' => ['bi-shield-check', 'success'],
    ];

    public function getIconAttribute(): string
    {
        return self::STYLES[$this->action][0] ?? 'bi-activity';
    }

    public function getColorAttribute(): string
    {
        return self::STYLES[$this->action][1] ?? 'secondary';
    }

    public static function displayValue(string $field, mixed $value): string
    {
        if (is_null($value) || $value === '') {
            return '—';
        }

        if ($field === 'image') {
            return __('image file');
        }

        $text = Str::limit((string) $value, 60);

        return in_array($text, ['Admin', 'User', 'Yes', 'No', 'changed'], true) ? __($text) : $text;
    }

    public function getLocalizedDescriptionAttribute(): string
    {
        $text = $this->description;

        if (app()->getLocale() === 'en') {
            return $text;
        }

        // Product "Name" created / updated / moved to trash / gallery updated ...
        if (preg_match('/^(Product|Category) "(.*)" (created|updated|moved to trash|deleted|restored|permanently deleted|gallery updated|variants updated)$/su', $text, $m)) {
            return __(':p0 ":p1" :p2', ['p0' => __($m[1]), 'p1' => $m[2], 'p2' => __($m[3])]);
        }

        // Created user "Name" / Updated user ... / Deleted user ...
        if (preg_match('/^(Created|Updated|Deleted) user "(.*)"$/su', $text, $m)) {
            return __(':p0 ":p1" :p2', ['p0' => __('User'), 'p1' => $m[2], 'p2' => __(strtolower($m[1]))]);
        }

        // Logged in, Logged out, Profile updated ...
        return __($text);
    }
}