<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\NamazTime;
use Carbon\Carbon;

class NamazTimeController extends Controller
{
    public function index()
    {
        $namazTimes = NamazTime::whereNull('date')->orderBy('id')->get();
        return view('admin.namaz', compact('namazTimes'));
    }

    public function show()
    {
        $namazTimes = NamazTime::whereNull('date')->orderBy('id')->get();
        $now = now();

        // Перевод дней недели
        $days = [
            'Monday'    => 'Душанбе',
            'Tuesday'   => 'Сешанбе',
            'Wednesday' => 'Чоршанбе',
            'Thursday'  => 'Панҷшанбе',
            'Friday'    => 'Ҷумъа',
            'Saturday'  => 'Шанбе',
            'Sunday'    => 'Якшанбе',
        ];

        // Перевод месяцев
        $months = [
            'January'   => 'Январ',
            'February'  => 'Феврал',
            'March'     => 'Март',
            'April'     => 'Апрел',
            'May'       => 'Май',
            'June'      => 'Июн',
            'July'      => 'Июл',
            'August'    => 'Август',
            'September' => 'Сентябр',
            'October'   => 'Октябр',
            'November'  => 'Ноябр',
            'December'  => 'Декабр',
        ];

        // Формирование таджикской даты
        $carbon = Carbon::now();
        $dayName = $days[$carbon->format('l')];
        $monthName = $months[$carbon->format('F')];
        $day = $carbon->format('d');

        $tajikDate = "$dayName, $day-$monthName";

        // Интервалы активности
        $namazIntervals = [
            1 => ['before' => 53, 'after' => 44],   // Бомдод
            2 => ['before' => 0,  'after' => 295],  // Пешин
            3 => ['before' => 23, 'after' => 78],   // Аср
            4 => ['before' => 3,  'after' => 37],   // Шом
            5 => ['before' => 2,  'after' => 401],  // Хуфтан
        ];

        $activeNamaz = null;

        foreach ($namazTimes as $namaz) {
            $time = Carbon::parse($namaz->time);
            $id = $namaz->id;

            if (!isset($namazIntervals[$id])) continue;

            $before = $namazIntervals[$id]['before'];
            $after  = $namazIntervals[$id]['after'];

            $start = $time->copy()->subMinutes($before);
            $end = $time->copy()->addMinutes($after);

            if ($end->lt($start)) {
                $end->addDay();
            }

            if ($now->between($start, $end)) {
                $activeNamaz = $namaz->name;
                break;
            }
        }

        return view('show', [
            'namazTimes' => $namazTimes,
            'activeNamaz' => $activeNamaz,
            'tajikDate' => $tajikDate,
        ]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:namaz_times,id',
            'time' => 'required|date_format:H:i',
        ]);

        $namaz = NamazTime::find($request->id);
        $namaz->time = $request->time;
        $namaz->save();

        return redirect()->route('admin.namaz')->with('success', 'Время обновлено!');
    }
}
