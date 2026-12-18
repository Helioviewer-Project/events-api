<?php

declare(strict_types=1);

namespace Helioviewer\EventsApi\Events;

/**
 * Event type codes (legacy_type) and their names, per source. Copied from the
 * api repo's EventTypeCatalogue::MAP; keep the two in step.
 *
 * @package    Helioviewer\EventsApi\Events
 * @author     Kasim Necdet Percinel <kasim.n.percinel@nasa.gov>
 * @see        https://github.com/Helioviewer-Project/api/blob/main/src/Event/EventTypeCatalogue.php
 */
class EventTypes
{
    public const MAP = [
        'HEK' => [
            'AR' => 'Active Region',
            'CE' => 'CME',
            'CH' => 'Coronal Hole',
            'EF' => 'Emerging Flux',
            'FI' => 'Filament',
            'FL' => 'Flare',
            'SG' => 'Sigmoid',
            'CC' => 'Coronal Cavity',
            'CD' => 'Coronal Dimming',
            'CJ' => 'Coronal Jet',
            'CR' => 'Coronal Rain',
            'CW' => 'Coronal Wave',
            'ER' => 'Eruption',
            'FA' => 'Filament Activation',
            'FE' => 'Filament Eruption',
            'LP' => 'Loop',
            'OS' => 'Oscillation',
            'PG' => 'Plage',
            'SP' => 'Spray Surge',
            'SS' => 'Sunspot',
            'OT' => 'Other',
            'NR' => 'Nothing Reported',
            'TO' => 'Topological Object',
            'HY' => 'Hypothesis',
            'BU' => 'UVBurst',
            'EE' => 'Explosive Event',
            'PB' => 'Prominence Bubble',
            'PT' => 'Peacock Tail',
            'EP' => 'SEPs',
            'IC' => 'ICMEs',
            'SR' => 'SIRs',
        ],
        'CCMC' => [
            'C3' => 'DONKI',
            'FP' => 'Solar Flare Predictions',
        ],
        'RHESSI' => [
            'F2' => 'Solar Flares',
        ],
        'WSA' => [
            'MC' => 'Magnetic Connectivity',
            'CH' => 'Coronal Hole',
        ],
    ];

    /**
     * Every code with its name, all sources together (a code names the same
     * type wherever it appears: DONKI flares carry HEK's FL).
     *
     * @return array<string, string> e.g. ['FL' => 'Flare', 'MC' => 'Magnetic Connectivity']
     */
    public function names(): array
    {
        return array_merge(...array_values(self::MAP));
    }

    /**
     * The name of one code, e.g. 'FL' → 'Flare'.
     *
     * @param string $code Event type code (an event's legacy_type)
     * @return string|null Null for an unknown code
     */
    public function name(string $code): ?string
    {
        return $this->names()[$code] ?? null;
    }
}
