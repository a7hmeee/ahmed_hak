<?php

namespace Database\Seeders;

use App\Enums\ActivityType;
use App\Models\ActivityLog;
use App\Models\Event;
use App\Models\Opportunity;
use App\Models\Request;
use App\Models\Service;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Database\Seeder;

class ActivityLogsSeeder extends Seeder
{
    public function run(): void
    {
        $now = CarbonImmutable::now();

        // Collect created_at timestamps from existing records for realistic log generation
        $serviceIds = Service::pluck('id', 'created_at')->mapWithKeys(fn ($id, $ts) => [
            CarbonImmutable::parse($ts)->timestamp => ['id' => $id, 'type' => 'service'],
        ]);
        $requestIds = Request::pluck('id', 'created_at')->mapWithKeys(fn ($id, $ts) => [
            CarbonImmutable::parse($ts)->timestamp => ['id' => $id, 'type' => 'request'],
        ]);
        $opportunityIds = Opportunity::pluck('id', 'created_at')->mapWithKeys(fn ($id, $ts) => [
            CarbonImmutable::parse($ts)->timestamp => ['id' => $id, 'type' => 'opportunity'],
        ]);
        $eventIds = Event::pluck('id', 'created_at')->mapWithKeys(fn ($id, $ts) => [
            CarbonImmutable::parse($ts)->timestamp => ['id' => $id, 'type' => 'event'],
        ]);

        $allEntities = collect($serviceIds)
            ->merge($requestIds)
            ->merge($opportunityIds)
            ->merge($eventIds)
            ->sortKeys();

        $userIdByEntity = [];
        foreach (Service::all(['id', 'user_id']) as $s) {
            $userIdByEntity['service_' . $s->id] = $s->user_id;
        }
        foreach (Request::all(['id', 'user_id']) as $r) {
            $userIdByEntity['request_' . $r->id] = $r->user_id;
        }
        foreach (Opportunity::all(['id', 'user_id']) as $o) {
            $userIdByEntity['opportunity_' . $o->id] = $o->user_id;
        }
        foreach (Event::all(['id', 'user_id']) as $e) {
            $userIdByEntity['event_' . $e->id] = $e->user_id;
        }

        $users = User::pluck('id');
        $adminIds = User::where('role', 'admin')->pluck('id')->toArray();

        // Build activity logs timeline: each entity creation gets a log entry,
        // plus extra logs for status transitions on older records
        $logs = [];

        // 1. Service creation logs
        foreach (Service::all() as $service) {
            $logTime = CarbonImmutable::parse($service->created_at);
            $logs[] = [
                'user_id' => $service->user_id,
                'type' => ActivityType::ServiceCreated,
                'entity_type' => 'Service',
                'entity_id' => $service->id,
                'description' => 'تم إضافة خدمة جديدة: ' . $service->title,
                'created_at' => $logTime,
            ];

            // Some services were updated later
            if ($logTime->diffInDays($now) > 60 && mt_rand(1, 100) <= 40) {
                $updateTime = $logTime->addDays(mt_rand(30, min(180, $logTime->diffInDays($now))));
                $logs[] = [
                    'user_id' => $service->user_id,
                    'type' => ActivityType::ServiceUpdated,
                    'entity_type' => 'Service',
                    'entity_id' => $service->id,
                    'description' => 'تم تحديث معلومات الخدمة: ' . $service->title,
                    'created_at' => $updateTime,
                ];
            }
        }

        // 2. Request creation + resolution logs
        foreach (Request::all() as $request) {
            $logTime = CarbonImmutable::parse($request->created_at);
            $logs[] = [
                'user_id' => $request->user_id,
                'type' => ActivityType::RequestCreated,
                'entity_type' => 'Request',
                'entity_id' => $request->id,
                'description' => 'تم تقديم طلب مساعدة جديد: ' . $request->title,
                'created_at' => $logTime,
            ];

            $resolutionTime = $request->updated_at ? CarbonImmutable::parse($request->updated_at) : null;

            if ($request->status->value === 'in_progress' && $resolutionTime && $resolutionTime->ne($logTime)) {
                $logs[] = [
                    'user_id' => $users->random(),
                    'type' => ActivityType::RequestInProgress,
                    'entity_type' => 'Request',
                    'entity_id' => $request->id,
                    'description' => 'بدأ العمل على طلب المساعدة: ' . $request->title,
                    'created_at' => $resolutionTime,
                ];
            }

            if ($request->status->value === 'resolved' && $resolutionTime && $resolutionTime->ne($logTime)) {
                $logs[] = [
                    'user_id' => $users->random(),
                    'type' => ActivityType::RequestResolved,
                    'entity_type' => 'Request',
                    'entity_id' => $request->id,
                    'description' => 'تم حل طلب المساعدة: ' . $request->title,
                    'created_at' => $resolutionTime,
                ];
            }
        }

        // 3. Opportunity creation + closure logs
        foreach (Opportunity::all() as $opportunity) {
            $logTime = CarbonImmutable::parse($opportunity->created_at);
            $logs[] = [
                'user_id' => $opportunity->user_id,
                'type' => ActivityType::OpportunityCreated,
                'entity_type' => 'Opportunity',
                'entity_id' => $opportunity->id,
                'description' => 'تم نشر فرصة جديدة: ' . $opportunity->title,
                'created_at' => $logTime,
            ];

            if (in_array($opportunity->status->value, ['expired', 'closed'], true)) {
                $closeTime = $opportunity->updated_at
                    ? CarbonImmutable::parse($opportunity->updated_at)
                    : $logTime->addDays(mt_rand(30, 90));
                $logs[] = [
                    'user_id' => $opportunity->user_id,
                    'type' => ActivityType::OpportunityClosed,
                    'entity_type' => 'Opportunity',
                    'entity_id' => $opportunity->id,
                    'description' => 'تم إنهاء الفرصة: ' . $opportunity->title,
                    'created_at' => $closeTime,
                ];
            }
        }

        // 4. Event creation + cancellation logs
        foreach (Event::all() as $event) {
            $logTime = CarbonImmutable::parse($event->created_at);
            $logs[] = [
                'user_id' => $event->user_id,
                'type' => ActivityType::EventCreated,
                'entity_type' => 'Event',
                'entity_id' => $event->id,
                'description' => 'تم إنشاء حدث جديد: ' . $event->title,
                'created_at' => $logTime,
            ];

            if ($event->status->value === 'cancelled') {
                $cancelTime = $event->updated_at
                    ? CarbonImmutable::parse($event->updated_at)
                    : $logTime->addDays(mt_rand(5, 20));
                $logs[] = [
                    'user_id' => $event->user_id,
                    'type' => ActivityType::EventCancelled,
                    'entity_type' => 'Event',
                    'entity_id' => $event->id,
                    'description' => 'تم إلغاء الحدث: ' . $event->title,
                    'created_at' => $cancelTime,
                ];
            }
        }

        // 5. Additional random activity: admins periodically updating things (adds realism)
        foreach ($adminIds as $adminId) {
            $numActions = mt_rand(3, 6);
            for ($i = 0; $i < $numActions; $i++) {
                $daysAgo = mt_rand(1, 700);
                $actionTime = $now->subDays($daysAgo)->startOfDay()->addHours(mt_rand(8, 16))->addMinutes(mt_rand(0, 59));

                $entityRoll = mt_rand(1, 4);
                $entityType = match ($entityRoll) {
                    1 => 'Service',
                    2 => 'Request',
                    3 => 'Opportunity',
                    4 => 'Event',
                };

                $entityIds = match ($entityType) {
                    'Service' => Service::pluck('id')->toArray(),
                    'Request' => Request::pluck('id')->toArray(),
                    'Opportunity' => Opportunity::pluck('id')->toArray(),
                    'Event' => Event::pluck('id')->toArray(),
                };

                if (empty($entityIds)) {
                    continue;
                }

                $entityId = $entityIds[array_rand($entityIds)];
                $type = match ($entityType) {
                    'Service' => ActivityType::ServiceUpdated,
                    'Request' => ActivityType::RequestInProgress,
                    'Opportunity' => ActivityType::OpportunityClosed,
                    'Event' => ActivityType::EventCreated,
                };

                $logs[] = [
                    'user_id' => $adminId,
                    'type' => $type,
                    'entity_type' => $entityType,
                    'entity_id' => $entityId,
                    'description' => 'تحديث إداري لنشاط في المنصة',
                    'created_at' => $actionTime,
                ];
            }
        }

        // Sort all logs by created_at
        usort($logs, fn ($a, $b) => $a['created_at']->timestamp <=> $b['created_at']->timestamp);

        // Insert logs in chronological order (batch to avoid memory issues)
        $chunks = array_chunk($logs, 50);
        foreach ($chunks as $chunk) {
            $insertData = [];
            foreach ($chunk as $log) {
                $insertData[] = [
                    'user_id' => $log['user_id'],
                    'type' => $log['type']->value,
                    'entity_type' => $log['entity_type'],
                    'entity_id' => $log['entity_id'],
                    'description' => $log['description'],
                    'created_at' => $log['created_at'],
                ];
            }
            ActivityLog::insert($insertData);
        }
    }
}
