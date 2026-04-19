<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Appointment;
use Carbon\Carbon;
use App\Notifications\AppointmentReminder;

class SendAppointmentReminders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'appointments:remind';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Envoie un email de rappel aux clients qui ont un rendez-vous confirmé le lendemain';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // On récupère la date de demain
        $tomorrow = Carbon::tomorrow();

        // On cherche les rendez-vous confirmés pour demain
        $appointments = Appointment::where('status', 'confirmed')
                                   ->whereDate('appointment_time', $tomorrow)
                                   ->with(['user', 'service'])
                                   ->get();

        if ($appointments->isEmpty()) {
            $this->info("Aucun rendez-vous à rappeler pour le " . $tomorrow->format('d/m/Y') . ".");
            return;
        }

        $count = 0;
        foreach ($appointments as $appointment) {
            // Envoyer la notification de rappel
            $appointment->user->notify(new AppointmentReminder($appointment));
            $count++;
        }

        $this->info("{$count} appel(s) envoyé(s) avec succès pour le " . $tomorrow->format('d/m/Y') . ".");
    }
}
