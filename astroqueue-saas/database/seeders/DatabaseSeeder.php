<?php

namespace Database\Seeders;

use App\Enums\ObservationStatus;
use App\Enums\PlanType;
use App\Enums\TelescopeStatus;
use App\Enums\UserRole;
use App\Models\ObservationAuditLog;
use App\Models\ObservationRequest;
use App\Models\Observatory;
use App\Models\Telescope;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Tenant 1: Andes Deep Sky Observatory (Plan Pro)
        $andes = Observatory::create([
            'name' => 'Andes Deep Sky Observatory',
            'slug' => 'andes-deep-sky',
            'plan' => PlanType::Pro->value,
            'max_telescopes' => PlanType::Pro->defaultMaxTelescopes(),
            'monthly_request_quota' => PlanType::Pro->defaultMonthlyQuota(),
            'latitude' => 4.609710,
            'longitude' => -74.081750,
            'elevation_m' => 3150,
            'timezone' => 'America/Bogota',
            'webhook_url' => 'https://hooks.example.org/andes-telemetry',
        ]);

        $lucia = User::create([
            'observatory_id' => $andes->id,
            'name' => 'Lucia Castillo',
            'email' => 'lucia@andes-obs.org',
            'role' => UserRole::Owner->value,
            'password' => Hash::make('password123'),
        ]);

        $camilo = User::create([
            'observatory_id' => $andes->id,
            'name' => 'Camilo Beltran',
            'email' => 'camilo@andes-obs.org',
            'role' => UserRole::Astronomer->value,
            'password' => Hash::make('password123'),
        ]);

        $rc16 = Telescope::create([
            'observatory_id' => $andes->id,
            'name' => 'Andes Ritchey-Chrétien 16"',
            'code' => 'ANDES-RC16',
            'aperture_mm' => 406,
            'focal_length_mm' => 3250,
            'min_elevation_deg' => 25.0,
            'available_filters' => ['L', 'R', 'G', 'B', 'Ha', 'OIII'],
            'status' => TelescopeStatus::Online->value,
        ]);

        $cdk14 = Telescope::create([
            'observatory_id' => $andes->id,
            'name' => 'Paramo PlaneWave CDK14',
            'code' => 'ANDES-CDK14',
            'aperture_mm' => 356,
            'focal_length_mm' => 2563,
            'min_elevation_deg' => 20.0,
            'available_filters' => ['L', 'R', 'G', 'B', 'SII'],
            'status' => TelescopeStatus::Online->value,
        ]);

        $req1 = ObservationRequest::create([
            'observatory_id' => $andes->id,
            'telescope_id' => $rc16->id,
            'user_id' => $lucia->id,
            'target_name' => 'NGC 3372 (Eta Carinae Nebula)',
            'ra_deg' => 161.265000,
            'dec_deg' => -59.867778,
            'filter' => 'Ha',
            'exposure_sec' => 300,
            'subframes_count' => 12,
            'priority' => 1,
            'scheduled_start' => now()->addHours(2)->startOfHour(),
            'scheduled_end' => now()->addHours(3)->startOfHour(),
            'calculated_max_elevation_deg' => 25.52,
            'status' => ObservationStatus::Scheduled->value,
            'notes' => 'Narrowband H-alpha mosaic core frame.',
        ]);

        ObservationAuditLog::create([
            'observatory_id' => $andes->id,
            'observation_request_id' => $req1->id,
            'user_id' => $lucia->id,
            'previous_status' => ObservationStatus::Queued->value,
            'new_status' => ObservationStatus::Scheduled->value,
            'comment' => 'Validated meridian transit window and assigned to ANDES-RC16.',
        ]);

        ObservationRequest::create([
            'observatory_id' => $andes->id,
            'telescope_id' => $cdk14->id,
            'user_id' => $camilo->id,
            'target_name' => 'M42 (Orion Nebula)',
            'ra_deg' => 83.822083,
            'dec_deg' => -5.391111,
            'filter' => 'RGB',
            'exposure_sec' => 180,
            'subframes_count' => 20,
            'priority' => 2,
            'status' => ObservationStatus::Queued->value,
            'notes' => 'Trapezium HDR sequence.',
        ]);

        // Tenant 2: Atacama Student Array (Plan Academic - Aislado de Tenant 1)
        $atacama = Observatory::create([
            'name' => 'Atacama Student Array',
            'slug' => 'atacama-array',
            'plan' => PlanType::Academic->value,
            'max_telescopes' => PlanType::Academic->defaultMaxTelescopes(),
            'monthly_request_quota' => PlanType::Academic->defaultMonthlyQuota(),
            'latitude' => -24.627222,
            'longitude' => -70.404167,
            'elevation_m' => 2635,
            'timezone' => 'America/Santiago',
        ]);

        $adminAtacama = User::create([
            'observatory_id' => $atacama->id,
            'name' => 'Diego Morales',
            'email' => 'diego@atacama-array.cl',
            'role' => UserRole::Owner->value,
            'password' => Hash::make('password123'),
        ]);

        $ataScope = Telescope::create([
            'observatory_id' => $atacama->id,
            'name' => 'Atacama Newtonian 10"',
            'code' => 'ATA-N10',
            'aperture_mm' => 254,
            'focal_length_mm' => 1200,
            'min_elevation_deg' => 30.0,
            'available_filters' => ['L', 'R', 'G', 'B'],
            'status' => TelescopeStatus::Online->value,
        ]);

        ObservationRequest::create([
            'observatory_id' => $atacama->id,
            'telescope_id' => $ataScope->id,
            'user_id' => $adminAtacama->id,
            'target_name' => 'NGC 5128 (Centaurus A)',
            'ra_deg' => 201.365000,
            'dec_deg' => -43.019167,
            'filter' => 'L',
            'exposure_sec' => 240,
            'subframes_count' => 15,
            'priority' => 1,
            'status' => ObservationStatus::Queued->value,
            'notes' => 'Dust lane photometry run.',
        ]);
    }
}