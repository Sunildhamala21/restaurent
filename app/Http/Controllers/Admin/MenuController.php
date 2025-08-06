<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\MenuItem;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function list()
    {
        $data['getRecord'] = Menu::all();
        $data['menus'] = MenuItem::with('children')->where('parent_id', null)->orderBy('display_order')->get();
        return view('admin.menu.list', $data);
    }

    public function add()
    {
        $data['pages'] = \App\Models\Page::all();
        $data['dining'] = \App\Models\Dining::all();
        $data['offer'] = \App\Models\Offer::all();
        $data['menuitems'] = \App\Models\Menuitems::all();
		$data['menucategory'] = \App\Models\Menucategory::all();
        return view('admin.menu.add', $data);
    }

    public function insert(Request $request)
	{
		$request->validate([
			'name' => 'required|unique:menus,name'
		]);

		$status = 0;
		$msg = "";
		$menu = new Menu;
		$menu->name = $request->name;
        $menu->slug = $this->create_slug_title($request->name);

		// $data_items = json_decode($request->menu_items, true);
        // Log::info($data_items);
        if ($menu->save()) {
        	if ($request->menu_items) {
        		$data_items = json_decode($request->menu_items, true);
		    	foreach ($data_items as $key => $item) {
		        	$this->loopTree($item, $menu->id, $key);
		    	}
        	}
        	$status = 1;
        	$msg = "Menu created successfully.";
            session()->flash('success', $msg);
        }

        return response()->json([
            'status' => $status,
            'success' => $msg
        ]);
	}

    public function edit($id)
	{
	    $menu = Menu::with([
            'menu_items.children' => function($q) {
                $q->orderBy('display_order', 'asc');
            }
        ])->find($id);
	    $menu_items = $menu->menu_items()->where('parent_id', '=', null)->orderBy('display_order', 'asc')->get();

        $data['menu'] = $menu;
        $data['menu_items'] = $menu_items;
	    $data['pages'] = \App\Models\Page::all();
		$data['menuitems'] = \App\Models\Menuitems::all();
		$data['menucategory'] = \App\Models\Menucategory::all();
        $data['dining'] = \App\Models\Dining::all();
        $data['offer'] = \App\Models\Offer::all();
        return view('admin.menu.edit', $data);
	}

    public function update(Request $request)
	{
		$request->validate([
			'name' => 'required|unique:menus,name,'.$request->id
		]);
		$status = 0;
		$msg = "";
        $menu = Menu::find($request->id);
		$menu->name = $request->name;
        $menu->slug = $this->create_slug_title($request->name);

		// $data_items = json_decode($request->menu_items, true);
        // Log::info($data_items);
        if ($menu->save()) {
        	if ($request->menu_items) {
        		// delete the existiong sub menus
        		if ($menu->menu_items) {
        			$menu->menu_items()->delete();
        		}

        		$data_items = json_decode($request->menu_items, true);
		    	foreach ($data_items as $key => $item) {
		        	$this->loopTree($item, $menu->id, $key);
		    	}
        	}
        	$status = 1;
        	$msg = "Menu updated successfully.";
            session()->flash('success', $msg);
        }

        return response()->json([
            'status' => $status,
            'success' => $msg
        ]);
	}

    public function loopTree($main_item, $menu_id, $dispay_order = 0, $parent_id = null)
	{
		// save the menu_item and check for its childresn.
		$menu_item = new MenuItem;
		$menu_item->name = $main_item['name'];
		$menu_item->slug = $this->create_slug_title($main_item['name']);
		$menu_item->menu_id = $menu_id;
		$menu_item->display_order = $dispay_order;

        if (isset($main_item['megaMenu'])) {
            $menu_item->mega_menu = $main_item['megaMenu'];
        }

		if ($parent_id) {
			$menu_item->parent_id = $parent_id;
		}

		// if the type is a model.
		if (!in_array($main_item['type'], ['main', 'custom'])) {
			$menu_item->menu_itemable_type = ucfirst($main_item['type']);
			$menu_item->menu_itemable_id = $main_item['id'];
		}

		if ($main_item['type'] == "custom") {
			$menu_item->link = $main_item['link'];
		}

		if ($menu_item->save()) {
    		// if children present call the loop tree again.
    		if (isset($main_item['children']) && !empty($main_item['children'])) {
    			foreach ($main_item['children'] as $key => $value) {
	    			$this->loopTree($value, $menu_id, $key, $menu_item->id);
    			}
    		}
		}
    	return true;
	}

    public function delete($id)
    {
        $menu = Menu::find($id);
        if ($menu) {
            $menu->delete();
            return redirect()->back()->with('success', 'Menu deleted successfully.');
        }
        return redirect()->back()->with('error', 'Menu not found.');
    }

}
