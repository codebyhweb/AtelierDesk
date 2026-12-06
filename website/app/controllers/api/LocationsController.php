<?php

namespace app\controllers\api;

/**
 * Location data for searchable country/state selects.
 */
class LocationsController extends ApiController
{
    /** GET /api/locations — countries + states (Nigeria only for now). */
    public function index()
    {
        $db = app()->db;

        $countries = [];
        foreach ($db->table('countries')->orderBy('name', 'ASC')->get() as $c) {
            $countries[] = [
                'id' => (int)$c['id'],
                'name' => $c['name'],
                'code' => $c['code'],
            ];
        }

        $states = [];
        foreach ($db->table('states')->orderBy('name', 'ASC')->get() as $s) {
            $states[] = [
                'id' => (int)$s['id'],
                'name' => $s['name'],
                'code' => $s['code'],
                'country_id' => (int)$s['country_id'],
            ];
        }

        return $this->success(['countries' => $countries, 'states' => $states]);
    }
}
