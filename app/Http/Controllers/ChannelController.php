<?php

namespace App\Http\Controllers;

use App\Models\DistributionChannel;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

// CRUD data master: saluran distribusi (khusus admin)
class ChannelController extends Controller
{
    private function meta(): array
    {
        return [
            'title'   => 'Saluran distribusi',
            'route'   => 'admin.channels',
            'columns' => ['name' => 'Nama saluran', 'fee_percent' => 'Komisi (%)'],
            'fields'  => [
                ['name' => 'name', 'label' => 'Nama saluran', 'type' => 'text'],
                ['name' => 'fee_percent', 'label' => 'Komisi / potongan (%)', 'type' => 'number', 'step' => '0.01'],
            ],
        ];
    }

    public function index()
    {
        return view('admin.master.index', ['meta' => $this->meta(), 'rows' => DistributionChannel::orderBy('name')->get()]);
    }

    public function create()
    {
        return view('admin.master.form', ['meta' => $this->meta(), 'row' => new DistributionChannel()]);
    }

    public function store(Request $request)
    {
        DistributionChannel::create($request->validate([
            'name'        => 'required|string|max:60|unique:distribution_channels,name',
            'fee_percent' => 'required|numeric|between:0,100',
        ]));

        return redirect()->route('admin.channels.index')->with('status', 'Saluran ditambahkan.');
    }

    public function edit(DistributionChannel $channel)
    {
        return view('admin.master.form', ['meta' => $this->meta(), 'row' => $channel]);
    }

    public function update(Request $request, DistributionChannel $channel)
    {
        $channel->update($request->validate([
            'name'        => ['required', 'string', 'max:60', Rule::unique('distribution_channels', 'name')->ignore($channel->id)],
            'fee_percent' => 'required|numeric|between:0,100',
        ]));

        return redirect()->route('admin.channels.index')->with('status', 'Saluran diperbarui.');
    }

    public function destroy(DistributionChannel $channel)
    {
        $channel->delete();

        return back()->with('status', 'Saluran dihapus.');
    }
}
