<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ClienteController extends Controller
{
    public function index()
    {
        $clientes = Cliente::latest()->get();
        return view('clientes.index', compact('clientes'));
    }

    public function create()
    {
        return view('clientes.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'telefono' => ['required', 'string', 'max:50'],
            'email' => ['required', 'email:filter', 'max:255'],
            'foto' => ['required', 'image', 'max:2048'],
        ], [
            'nombre.required' => 'O campo nome completo é obrigatório.',
            'telefono.required' => 'O campo telefone é obrigatório.',
            'email.required' => 'O campo e-mail é obrigatório.',
            'email.email' => 'O e-mail deve conter um domínio completo com um ponto (ex: cliente@dominio.com).',
            'foto.required' => 'O campo foto de perfil é obrigatório.',
            'foto.image' => 'O arquivo enviado deve ser uma imagem.',
            'foto.max' => 'A foto de perfil não pode ser maior que 2MB.',
        ]);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('clientes', 'public');
        }

        Cliente::create($data);

        return redirect()->route('clientes.index')
            ->with('success', 'Cliente criado com sucesso.');
    }

    public function show(Cliente $cliente)
    {
        return redirect()->route('clientes.index');
    }

    public function edit(Cliente $cliente)
    {
        return view('clientes.edit', compact('cliente'));
    }

    public function update(Request $request, Cliente $cliente)
    {
        $data = $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'telefono' => ['required', 'string', 'max:50'],
            'email' => ['required', 'email:filter', 'max:255'],
            'foto' => ['nullable', 'image', 'max:2048'], // opcional para substituição
        ], [
            'nombre.required' => 'O campo nome completo é obrigatório.',
            'telefono.required' => 'O campo telefone é obrigatório.',
            'email.required' => 'O campo e-mail é obrigatório.',
            'email.email' => 'O e-mail deve conter um domínio completo com um ponto (ex: cliente@dominio.com).',
            'foto.image' => 'O arquivo enviado deve ser uma imagem.',
            'foto.max' => 'A foto de perfil não pode ser maior que 2MB.',
        ]);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('clientes', 'public');
        }

        $cliente->update($data);

        return redirect()->route('clientes.index')
            ->with('success', 'Cliente atualizado com sucesso.');
    }

    public function destroy(Cliente $cliente)
    {
        $cliente->delete();

        return redirect()->route('clientes.index')
            ->with('success', 'Cliente excluído com sucesso.');
    }
}
