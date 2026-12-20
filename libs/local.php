<?php

declare(strict_types=1);

trait WiffiLocalLib
{
    public static $IS_MODULETYPEMISMATCH = IS_EBASE + 10;

    private function GetFormStatus()
    {
        $formStatus = $this->GetCommonFormStatus();

        $formStatus[] = ['code' => self::$IS_MODULETYPEMISMATCH, 'icon' => 'error', 'caption' => 'Instance is inactive (wrong wiffi-module)'];

        return $formStatus;
    }

    public static $WIFFI_MODULE_NONE = 0;
    public static $WIFFI_MODULE_WZ = 1;
    public static $WIFFI_MODULE_3 = 2;
    public static $AIRSNIFFER = 3;
    public static $AIRSNIFFER_MINI = 4;

    // Definition der Variablenprofile des Moduls (auch Grundlage der Darstellungen)
    private function ModuleVarProfile(string $ident): false|array
    {
        switch ($ident) {
            case 'Wiffi.MotionDetector':
                $def = [
                    'varType'      => VARIABLETYPE_BOOLEAN,
                    'suffix'       => '',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 0,
                    'icon'         => '',
                    'associations' => [
                        ['Wert' => false, 'Name' => $this->Translate('Off'), 'Farbe' => -1],
                        ['Wert' => true,  'Name' => $this->Translate('On'), 'Farbe' => 0xEE0000],
                    ],
                ];
                break;
            case 'Wiffi.NoiseDetector':
                $def = [
                    'varType'      => VARIABLETYPE_BOOLEAN,
                    'suffix'       => '',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 0,
                    'icon'         => '',
                    'associations' => [
                        ['Wert' => false, 'Name' => $this->Translate('Off'), 'Farbe' => -1],
                        ['Wert' => true,  'Name' => $this->Translate('On'), 'Farbe' => 0xEE0000],
                    ],
                ];
                break;
            case 'Wiffi.Azimut':
                $def = [
                    'varType'      => VARIABLETYPE_INTEGER,
                    'suffix'       => ' °',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 0,
                    'icon'         => '',
                    'associations' => [],
                ];
                break;
            case 'Wiffi.CO2':
                $def = [
                    'varType'      => VARIABLETYPE_INTEGER,
                    'suffix'       => ' ppm',
                    'min'          => 250,
                    'max'          => 2000,
                    'stepSize'     => 0,
                    'digits'       => 1,
                    'icon'         => 'Gauge',
                    'associations' => [
                        ['Wert' =>    0, 'Name' => '%d', 'Farbe' => 0x008000],
                        ['Wert' => 1000, 'Name' => '%d', 'Farbe' => 0xFFFF00],
                        ['Wert' => 1250, 'Name' => '%d', 'Farbe' => 0xFF8000],
                        ['Wert' => 1300, 'Name' => '%d', 'Farbe' => 0xFF0000],
                    ],
                ];
                break;
            case 'Wiffi.CO2_Equ':
                $def = [
                    'varType'      => VARIABLETYPE_INTEGER,
                    'suffix'       => ' ppm',
                    'min'          => 0,
                    'max'          => 5000,
                    'stepSize'     => 0,
                    'digits'       => 0,
                    'icon'         => 'Gauge',
                    'associations' => [],
                ];
                break;
            case 'Wiffi.Elevation':
                $def = [
                    'varType'      => VARIABLETYPE_INTEGER,
                    'suffix'       => ' °',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 0,
                    'icon'         => '',
                    'associations' => [],
                ];
                break;
            case 'Wiffi.IAQ':
                $def = [
                    'varType'      => VARIABLETYPE_INTEGER,
                    'suffix'       => '',
                    'min'          => 0,
                    'max'          => 500,
                    'stepSize'     => 0,
                    'digits'       => 0,
                    'icon'         => 'Fog',
                    'associations' => [
                        ['Wert' =>   0, 'Name' => '%d', 'Farbe' => 0x00E400],
                        ['Wert' => 50, 'Name' => '%d', 'Farbe' => 0xFFFF00],
                        ['Wert' => 100, 'Name' => '%d', 'Farbe' => 0xFF7E00],
                        ['Wert' => 150, 'Name' => '%d', 'Farbe' => 0xFF0000],
                        ['Wert' => 200, 'Name' => '%d', 'Farbe' => 0x99004C],
                        ['Wert' => 300, 'Name' => '%d', 'Farbe' => 0x595959],
                    ],
                ];
                break;
            case 'Wiffi.IAQ_note':
                $def = [
                    'varType'      => VARIABLETYPE_INTEGER,
                    'suffix'       => '',
                    'min'          => 0,
                    'max'          => 500,
                    'stepSize'     => 0,
                    'digits'       => 0,
                    'icon'         => 'Fog',
                    'associations' => [
                        ['Wert' => 1, 'Name' => $this->Translate('very good'), 'Farbe' => 0x00E400],
                        ['Wert' => 2, 'Name' => $this->Translate('good'), 'Farbe' => 0xFFFF00],
                        ['Wert' => 3, 'Name' => $this->Translate('satisfactory'), 'Farbe' => 0xFF7E00],
                        ['Wert' => 4, 'Name' => $this->Translate('marginal'), 'Farbe' => 0xFF0000],
                        ['Wert' => 5, 'Name' => $this->Translate('worse'), 'Farbe' => 0x99004C],
                        ['Wert' => 6, 'Name' => $this->Translate('poor'), 'Farbe' => 0x595959],
                    ],
                ];
                break;
            case 'Wiffi.min':
                $def = [
                    'varType'      => VARIABLETYPE_INTEGER,
                    'suffix'       => ' m',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 0,
                    'icon'         => 'Clock',
                    'associations' => [],
                ];
                break;
            case 'Wiffi.Percent':
                $def = [
                    'varType'      => VARIABLETYPE_INTEGER,
                    'suffix'       => ' %',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 0,
                    'icon'         => '',
                    'associations' => [],
                ];
                break;
            case 'Wiffi.sec':
                $def = [
                    'varType'      => VARIABLETYPE_INTEGER,
                    'suffix'       => ' s',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 0,
                    'icon'         => 'Clock',
                    'associations' => [],
                ];
                break;
            case 'Wiffi.Wifi':
                $def = [
                    'varType'      => VARIABLETYPE_INTEGER,
                    'suffix'       => ' dBm',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 0,
                    'icon'         => 'Intensity',
                    'associations' => [],
                ];
                break;
            case 'Wiffi.absHumidity':
                $def = [
                    'varType'      => VARIABLETYPE_FLOAT,
                    'suffix'       => ' g/m³',
                    'min'          => 10,
                    'max'          => 100,
                    'stepSize'     => 0,
                    'digits'       => 1,
                    'icon'         => 'Drops',
                    'associations' => [],
                ];
                break;
            case 'Wiffi.Dewpoint':
                $def = [
                    'varType'      => VARIABLETYPE_FLOAT,
                    'suffix'       => ' °C',
                    'min'          => 0,
                    'max'          => 30,
                    'stepSize'     => 0,
                    'digits'       => 0,
                    'icon'         => 'Drops',
                    'associations' => [],
                ];
                break;
            case 'Wiffi.Heatindex':
                $def = [
                    'varType'      => VARIABLETYPE_FLOAT,
                    'suffix'       => ' °C',
                    'min'          => 0,
                    'max'          => 100,
                    'stepSize'     => 0,
                    'digits'       => 0,
                    'icon'         => 'Temperature',
                    'associations' => [],
                ];
                break;
            case 'Wiffi.Humidity':
                $def = [
                    'varType'      => VARIABLETYPE_FLOAT,
                    'suffix'       => ' %',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 0,
                    'icon'         => 'Drops',
                    'associations' => [],
                ];
                break;
            case 'Wiffi.Lux':
                $def = [
                    'varType'      => VARIABLETYPE_FLOAT,
                    'suffix'       => ' lx',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 0,
                    'icon'         => 'Sun',
                    'associations' => [],
                ];
                break;
            case 'Wiffi.Particles':
                $def = [
                    'varType'      => VARIABLETYPE_FLOAT,
                    'suffix'       => ' µg/m³',
                    'min'          => 0,
                    'max'          => 100,
                    'stepSize'     => 0,
                    'digits'       => 2,
                    'icon'         => 'Gauge',
                    'associations' => [],
                ];
                break;
            case 'Wiffi.Pressure':
                $def = [
                    'varType'      => VARIABLETYPE_FLOAT,
                    'suffix'       => ' mbar',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 0,
                    'icon'         => 'Gauge',
                    'associations' => [],
                ];
                break;
            case 'Wiffi.RR0':
                $def = [
                    'varType'      => VARIABLETYPE_FLOAT,
                    'suffix'       => '',
                    'min'          => 0,
                    'max'          => 1,
                    'stepSize'     => 0,
                    'digits'       => 2,
                    'icon'         => 'Gauge',
                    'associations' => [],
                ];
                break;
            case 'Wiffi.Temperatur':
                $def = [
                    'varType'      => VARIABLETYPE_FLOAT,
                    'suffix'       => ' °C',
                    'min'          => -10,
                    'max'          => 30,
                    'stepSize'     => 0,
                    'digits'       => 1,
                    'icon'         => 'Temperature',
                    'associations' => [],
                ];
                break;
            case 'Wiffi.VOC':
                $def = [
                    'varType'      => VARIABLETYPE_FLOAT,
                    'suffix'       => '',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 2,
                    'icon'         => 'Gauge',
                    'associations' => [],
                ];
                break;
            default:
                $def = false;
                break;
        }
        return $def;
    }

    private function ModuleVarProfileNames(): array
    {
        return [
            'Wiffi.MotionDetector',
            'Wiffi.NoiseDetector',
            'Wiffi.Azimut',
            'Wiffi.CO2',
            'Wiffi.CO2_Equ',
            'Wiffi.Elevation',
            'Wiffi.IAQ',
            'Wiffi.IAQ_note',
            'Wiffi.min',
            'Wiffi.Percent',
            'Wiffi.sec',
            'Wiffi.Wifi',
            'Wiffi.absHumidity',
            'Wiffi.Dewpoint',
            'Wiffi.Heatindex',
            'Wiffi.Humidity',
            'Wiffi.Lux',
            'Wiffi.Particles',
            'Wiffi.Pressure',
            'Wiffi.RR0',
            'Wiffi.Temperatur',
            'Wiffi.VOC',
        ];
    }

    private function InstallVarProfiles(bool $reInstall = false): void
    {
        if ($reInstall) {
            $this->SendDebug(__FUNCTION__, 'reInstall=' . $this->bool2str($reInstall), 0);
        }

        $idents = $this->ModuleVarProfileNames();
        foreach ($idents as $ident) {
            $def = $this->ModuleVarProfile($ident);
            $this->CreateVarProfile($ident, $def['varType'], $def['suffix'], $def['min'], $def['max'], $def['stepSize'], $def['digits'], $def['icon'], $def['associations'], $reInstall);
        }
    }

    // Darstellung statt Variablenprofil (aufgerufen von CommonMaintainVariable(), nur wenn Darstellungen gewählt sind)
    private function ModuleMaintainVariable(string $ident, string $profile, bool $withAction)
    {
        $def = $this->ModuleVarProfile($profile);
        if ($def == false) {
            return null;
        }
        return $this->VarProfile2Presentation($def, $withAction);
    }
}
