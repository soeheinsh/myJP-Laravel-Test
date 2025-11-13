<?php

namespace App\Http\Controllers;

use App\Models\Data;
use Illuminate\Http\Request;

class DataController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $dataList = Data::orderBy('created_at', 'asc')->get();
        return view('dashboard', compact('dataList'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('register');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:20',
            'category' => 'required|in:カテゴリ１,カテゴリ２,カテゴリ３',
            'content' => 'required|string|max:200'
        ], [
            'title.required' => 'タイトルを入力してください',
            'title.max' => 'タイトルは20文字以内で入力してください',
            'category.required' => 'カテゴリを選択してください',
            'category.in' => 'カテゴリは不正な値です',
            'content.required' => '本文を入力してください',
            'content.max' => '本文は200文字以内で入力してください'
        ]);

        Data::create($request->all());

        return redirect()->route('dashboard')->with('success', 'データが登録されました！');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data = Data::findOrFail($id);
        return view('edit', compact('data'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'title' => 'required|string|max:20',
            'category' => 'required|in:カテゴリ１,カテゴリ２,カテゴリ３',
            'content' => 'required|string|max:200'
        ], [
            'title.required' => 'タイトルを入力してください',
            'title.max' => 'タイトルは20文字以内で入力してください',
            'category.required' => 'カテゴリを選択してください',
            'category.in' => 'カテゴリは不正な値です',
            'content.required' => '本文を入力してください',
            'content.max' => '本文は200文字以内で入力してください'
        ]);

        $data = Data::findOrFail($id);
        $data->update($request->all());

        return redirect()->route('dashboard')->with('success', 'データが更新されました！');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $data = Data::findOrFail($id);
        $data->delete();

        return redirect()->route('dashboard')->with('success', 'データが削除されました！');
    }
}
