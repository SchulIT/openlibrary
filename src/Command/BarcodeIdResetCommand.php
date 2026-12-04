<?php

namespace App\Command;

use App\Settings\BarcodeIdSettings;
use Jbtronics\SettingsBundle\Manager\SettingsManagerInterface;
use Psr\Clock\ClockInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\Scheduler\Attribute\AsCronTask;

#[AsCommand('app:reset:barcode', description: 'Setzt den Barcode-Zähler am Jahresanfang zurück. Sollte nicht manuell ausgeführt werden (und falls doch, dann nur am Anfang des Kalenderjahres.')]
#[AsCronTask('@yearly')]
readonly class BarcodeIdResetCommand {

    public function __construct(
        private SettingsManagerInterface $settingsManager,
        private BarcodeIdSettings $settings,
        private ClockInterface $clock
    ) { }

    public function __invoke(SymfonyStyle $io): int {
        $currentYear = intval($this->clock->now()->format('Y'));

        $io->info(sprintf('Aktueller Barcode-Zähler: %d/%d', $this->settings->currentYear, $this->settings->currentSequence));

        if($currentYear === $this->settings->currentYear) {
            $io->warning('Der Barcode-Zähler wird nicht geändert, da er bereits dem aktuellen Jahr entspricht.');
            return Command::INVALID;
        }

        if($currentYear < $this->settings->currentYear) {
            $io->error('Irgendetwas ist merkwürdig. Das aktuelle Jahr ist kleiner als das eingetragene Jahr. Mache nichts.');
            return Command::FAILURE;
        }

        $this->settings->currentYear = $currentYear;
        $this->settings->currentSequence = 1;

        $this->settingsManager->save($this->settings);

        $io->success(sprintf('Barcode-Zähler auf %d/%d gesetzt.', $this->settings->currentYear, $this->settings->currentSequence));

        return Command::SUCCESS;
    }
}
