<?php

// @formatter:off
// phpcs:ignoreFile
/**
 * A helper file for your Eloquent Models
 * Copy the phpDocs from this file to the correct Model,
 * And remove them from this file, to prevent double declarations.
 *
 * @author Barry vd. Heuvel <barryvdh@gmail.com>
 */


namespace App\Models{
/**
 * @property int $id
 * @property int $user_id
 * @property string $activity
 * @property string $description
 * @property string|null $before
 * @property string|null $after
 * @property string|null $ip_address
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read mixed $details
 * @property-read \App\Models\User $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ActivityLog newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ActivityLog newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ActivityLog query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ActivityLog whereActivity($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ActivityLog whereAfter($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ActivityLog whereBefore($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ActivityLog whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ActivityLog whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ActivityLog whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ActivityLog whereIpAddress($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ActivityLog whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ActivityLog whereUserId($value)
 */
	class ActivityLog extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $ip_address
 * @property string|null $label
 * @property int $is_active
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AllowedIP newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AllowedIP newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AllowedIP query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AllowedIP whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AllowedIP whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AllowedIP whereIpAddress($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AllowedIP whereIsActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AllowedIP whereLabel($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AllowedIP whereUpdatedAt($value)
 */
	class AllowedIP extends \Eloquent {}
}

namespace App\Models{
/**
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Detailprofile newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Detailprofile newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Detailprofile query()
 */
	class Detailprofile extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $nama_lokasi
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LokasiGudang newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LokasiGudang newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LokasiGudang query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LokasiGudang whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LokasiGudang whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LokasiGudang whereNamaLokasi($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LokasiGudang whereUpdatedAt($value)
 */
	class LokasiGudang extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id_produk
 * @property string $kode_produk
 * @property string $nama_produk
 * @property int $harga
 * @property int $kategori_id
 * @property int|null $id_supplier
 * @property string $deskripsi_produk
 * @property string|null $gambar
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\StokGudang|null $stokGudang
 * @property-read \App\Models\Suplayer|null $suplayer
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Produk newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Produk newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Produk query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Produk whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Produk whereDeskripsiProduk($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Produk whereGambar($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Produk whereHarga($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Produk whereIdProduk($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Produk whereIdSupplier($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Produk whereKategoriId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Produk whereKodeProduk($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Produk whereNamaProduk($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Produk whereUpdatedAt($value)
 */
	class Produk extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $id_produk
 * @property int $stok_sekarang
 * @property int|null $lokasi_id
 * @property int $stok_minimum
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\LokasiGudang|null $lokasi
 * @property-read \App\Models\Produk $produk
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StokGudang newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StokGudang newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StokGudang query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StokGudang whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StokGudang whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StokGudang whereIdProduk($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StokGudang whereLokasiId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StokGudang whereStokMinimum($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StokGudang whereStokSekarang($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StokGudang whereUpdatedAt($value)
 */
	class StokGudang extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id_supplier
 * @property int $id_kategori
 * @property string $nama
 * @property string $profile
 * @property string $email
 * @property string|null $nama_perusahaan
 * @property string $alamat
 * @property string $no_telpon
 * @property string $photo
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\kategori $kategori
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Produk> $produks
 * @property-read int|null $produks_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Suplayer newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Suplayer newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Suplayer query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Suplayer whereAlamat($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Suplayer whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Suplayer whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Suplayer whereIdKategori($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Suplayer whereIdSupplier($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Suplayer whereNama($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Suplayer whereNamaPerusahaan($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Suplayer whereNoTelpon($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Suplayer wherePhoto($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Suplayer whereProfile($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Suplayer whereUpdatedAt($value)
 */
	class Suplayer extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property string|null $photo
 * @property string|null $alamat
 * @property string|null $no_telpon
 * @property \Illuminate\Support\Carbon|null $email_verified_at
 * @property string $role
 * @property string $status
 * @property string $password
 * @property string|null $remember_token
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Notifications\DatabaseNotificationCollection<int, \Illuminate\Notifications\DatabaseNotification> $notifications
 * @property-read int|null $notifications_count
 * @method static \Database\Factories\UserFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereAlamat($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmailVerifiedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereNoTelpon($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User wherePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User wherePhoto($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereRememberToken($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereRole($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereUpdatedAt($value)
 */
	class User extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $user_id
 * @property string $unique_id
 * @property string $otp
 * @property string $type
 * @property string $send_via
 * @property int $resend
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Verification newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Verification newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Verification query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Verification whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Verification whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Verification whereOtp($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Verification whereResend($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Verification whereSendVia($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Verification whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Verification whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Verification whereUniqueId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Verification whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Verification whereUserId($value)
 */
	class Verification extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id_kategori
 * @property string $nama_kategori
 * @property string $deskripsi
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|kategori newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|kategori newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|kategori query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|kategori whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|kategori whereDeskripsi($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|kategori whereIdKategori($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|kategori whereNamaKategori($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|kategori whereUpdatedAt($value)
 */
	class kategori extends \Eloquent {}
}

