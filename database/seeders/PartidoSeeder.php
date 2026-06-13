<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Partido;
use Carbon\Carbon;

class PartidoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Tu JSON con los 72 partidos
        $jsonPartidos = '[
            {"fixture":{"id":1,"date":"2026-06-11T14:00:00-05:00","status":{"short":"FT"}},"league":{"round":"Grupo A"},"teams":{"home":{"name":"México","logo":"https://flagcdn.com/w80/mx.png"},"away":{"name":"Sudáfrica","logo":"https://flagcdn.com/w80/za.png"}},"goals":{"home":2,"away":0}},
            {"fixture":{"id":2,"date":"2026-06-11T21:00:00-05:00","status":{"short":"FT"}},"league":{"round":"Grupo A"},"teams":{"home":{"name":"Corea del Sur","logo":"https://flagcdn.com/w80/kr.png"},"away":{"name":"Chequia","logo":"https://flagcdn.com/w80/cz.png"}},"goals":{"home":2,"away":1}},
            {"fixture":{"id":3,"date":"2026-06-12T14:00:00-05:00","status":{"short":"NS"}},"league":{"round":"Grupo B"},"teams":{"home":{"name":"Canadá","logo":"https://flagcdn.com/w80/ca.png"},"away":{"name":"Bosnia y Herzegovina","logo":"https://flagcdn.com/w80/ba.png"}},"goals":{"home":null,"away":null}},
            {"fixture":{"id":4,"date":"2026-06-12T20:00:00-05:00","status":{"short":"NS"}},"league":{"round":"Grupo D"},"teams":{"home":{"name":"Estados Unidos","logo":"https://flagcdn.com/w80/us.png"},"away":{"name":"Paraguay","logo":"https://flagcdn.com/w80/py.png"}},"goals":{"home":null,"away":null}},
            {"fixture":{"id":5,"date":"2026-06-13T14:00:00-05:00","status":{"short":"NS"}},"league":{"round":"Grupo B"},"teams":{"home":{"name":"Catar","logo":"https://flagcdn.com/w80/qa.png"},"away":{"name":"Suiza","logo":"https://flagcdn.com/w80/ch.png"}},"goals":{"home":null,"away":null}},
            {"fixture":{"id":6,"date":"2026-06-13T17:00:00-05:00","status":{"short":"NS"}},"league":{"round":"Grupo C"},"teams":{"home":{"name":"Brasil","logo":"https://flagcdn.com/w80/br.png"},"away":{"name":"Marruecos","logo":"https://flagcdn.com/w80/ma.png"}},"goals":{"home":null,"away":null}},
            {"fixture":{"id":7,"date":"2026-06-13T20:00:00-05:00","status":{"short":"NS"}},"league":{"round":"Grupo C"},"teams":{"home":{"name":"Haití","logo":"https://flagcdn.com/w80/ht.png"},"away":{"name":"Escocia","logo":"https://flagcdn.com/w80/gb-sct.png"}},"goals":{"home":null,"away":null}},
            {"fixture":{"id":8,"date":"2026-06-13T23:00:00-05:00","status":{"short":"NS"}},"league":{"round":"Grupo D"},"teams":{"home":{"name":"Australia","logo":"https://flagcdn.com/w80/au.png"},"away":{"name":"Turquía","logo":"https://flagcdn.com/w80/tr.png"}},"goals":{"home":null,"away":null}},
            {"fixture":{"id":9,"date":"2026-06-14T12:00:00-05:00","status":{"short":"NS"}},"league":{"round":"Grupo E"},"teams":{"home":{"name":"Alemania","logo":"https://flagcdn.com/w80/de.png"},"away":{"name":"Curazao","logo":"https://flagcdn.com/w80/cw.png"}},"goals":{"home":null,"away":null}},
            {"fixture":{"id":10,"date":"2026-06-14T15:00:00-05:00","status":{"short":"NS"}},"league":{"round":"Grupo F"},"teams":{"home":{"name":"Países Bajos","logo":"https://flagcdn.com/w80/nl.png"},"away":{"name":"Japón","logo":"https://flagcdn.com/w80/jp.png"}},"goals":{"home":null,"away":null}},
            {"fixture":{"id":11,"date":"2026-06-14T18:00:00-05:00","status":{"short":"NS"}},"league":{"round":"Grupo E"},"teams":{"home":{"name":"Costa de Marfil","logo":"https://flagcdn.com/w80/ci.png"},"away":{"name":"Ecuador","logo":"https://flagcdn.com/w80/ec.png"}},"goals":{"home":null,"away":null}},
            {"fixture":{"id":12,"date":"2026-06-14T21:00:00-05:00","status":{"short":"NS"}},"league":{"round":"Grupo F"},"teams":{"home":{"name":"Suecia","logo":"https://flagcdn.com/w80/se.png"},"away":{"name":"Túnez","logo":"https://flagcdn.com/w80/tn.png"}},"goals":{"home":null,"away":null}},
            {"fixture":{"id":13,"date":"2026-06-15T11:00:00-05:00","status":{"short":"NS"}},"league":{"round":"Grupo H"},"teams":{"home":{"name":"España","logo":"https://flagcdn.com/w80/es.png"},"away":{"name":"Cabo Verde","logo":"https://flagcdn.com/w80/cv.png"}},"goals":{"home":null,"away":null}},
            {"fixture":{"id":14,"date":"2026-06-15T14:00:00-05:00","status":{"short":"NS"}},"league":{"round":"Grupo G"},"teams":{"home":{"name":"Bélgica","logo":"https://flagcdn.com/w80/be.png"},"away":{"name":"Egipto","logo":"https://flagcdn.com/w80/eg.png"}},"goals":{"home":null,"away":null}},
            {"fixture":{"id":15,"date":"2026-06-15T17:00:00-05:00","status":{"short":"NS"}},"league":{"round":"Grupo H"},"teams":{"home":{"name":"Arabia Saudita","logo":"https://flagcdn.com/w80/sa.png"},"away":{"name":"Uruguay","logo":"https://flagcdn.com/w80/uy.png"}},"goals":{"home":null,"away":null}},
            {"fixture":{"id":16,"date":"2026-06-15T20:00:00-05:00","status":{"short":"NS"}},"league":{"round":"Grupo G"},"teams":{"home":{"name":"Irán","logo":"https://flagcdn.com/w80/ir.png"},"away":{"name":"Nueva Zelanda","logo":"https://flagcdn.com/w80/nz.png"}},"goals":{"home":null,"away":null}},
            {"fixture":{"id":17,"date":"2026-06-16T14:00:00-05:00","status":{"short":"NS"}},"league":{"round":"Grupo I"},"teams":{"home":{"name":"Francia","logo":"https://flagcdn.com/w80/fr.png"},"away":{"name":"Senegal","logo":"https://flagcdn.com/w80/sn.png"}},"goals":{"home":null,"away":null}},
            {"fixture":{"id":18,"date":"2026-06-16T17:00:00-05:00","status":{"short":"NS"}},"league":{"round":"Grupo I"},"teams":{"home":{"name":"Irak","logo":"https://flagcdn.com/w80/iq.png"},"away":{"name":"Noruega","logo":"https://flagcdn.com/w80/no.png"}},"goals":{"home":null,"away":null}},
            {"fixture":{"id":19,"date":"2026-06-16T20:00:00-05:00","status":{"short":"NS"}},"league":{"round":"Grupo J"},"teams":{"home":{"name":"Argentina","logo":"https://flagcdn.com/w80/ar.png"},"away":{"name":"Argelia","logo":"https://flagcdn.com/w80/dz.png"}},"goals":{"home":null,"away":null}},
            {"fixture":{"id":20,"date":"2026-06-16T23:00:00-05:00","status":{"short":"NS"}},"league":{"round":"Grupo J"},"teams":{"home":{"name":"Austria","logo":"https://flagcdn.com/w80/at.png"},"away":{"name":"Jordania","logo":"https://flagcdn.com/w80/jo.png"}},"goals":{"home":null,"away":null}},
            {"fixture":{"id":21,"date":"2026-06-17T12:00:00-05:00","status":{"short":"NS"}},"league":{"round":"Grupo K"},"teams":{"home":{"name":"Portugal","logo":"https://flagcdn.com/w80/pt.png"},"away":{"name":"RD Congo","logo":"https://flagcdn.com/w80/cd.png"}},"goals":{"home":null,"away":null}},
            {"fixture":{"id":22,"date":"2026-06-17T15:00:00-05:00","status":{"short":"NS"}},"league":{"round":"Grupo L"},"teams":{"home":{"name":"Inglaterra","logo":"https://flagcdn.com/w80/gb-eng.png"},"away":{"name":"Croacia","logo":"https://flagcdn.com/w80/hr.png"}},"goals":{"home":null,"away":null}},
            {"fixture":{"id":23,"date":"2026-06-17T18:00:00-05:00","status":{"short":"NS"}},"league":{"round":"Grupo L"},"teams":{"home":{"name":"Ghana","logo":"https://flagcdn.com/w80/gh.png"},"away":{"name":"Panamá","logo":"https://flagcdn.com/w80/pa.png"}},"goals":{"home":null,"away":null}},
            {"fixture":{"id":24,"date":"2026-06-17T21:00:00-05:00","status":{"short":"NS"}},"league":{"round":"Grupo K"},"teams":{"home":{"name":"Uzbekistán","logo":"https://flagcdn.com/w80/uz.png"},"away":{"name":"Colombia","logo":"https://flagcdn.com/w80/co.png"}},"goals":{"home":null,"away":null}},
            {"fixture":{"id":25,"date":"2026-06-18T11:00:00-05:00","status":{"short":"NS"}},"league":{"round":"Grupo A"},"teams":{"home":{"name":"Chequia","logo":"https://flagcdn.com/w80/cz.png"},"away":{"name":"Sudáfrica","logo":"https://flagcdn.com/w80/za.png"}},"goals":{"home":null,"away":null}},
            {"fixture":{"id":26,"date":"2026-06-18T14:00:00-05:00","status":{"short":"NS"}},"league":{"round":"Grupo B"},"teams":{"home":{"name":"Suiza","logo":"https://flagcdn.com/w80/ch.png"},"away":{"name":"Bosnia y Herzegovina","logo":"https://flagcdn.com/w80/ba.png"}},"goals":{"home":null,"away":null}},
            {"fixture":{"id":27,"date":"2026-06-18T17:00:00-05:00","status":{"short":"NS"}},"league":{"round":"Grupo B"},"teams":{"home":{"name":"Canadá","logo":"https://flagcdn.com/w80/ca.png"},"away":{"name":"Catar","logo":"https://flagcdn.com/w80/qa.png"}},"goals":{"home":null,"away":null}},
            {"fixture":{"id":28,"date":"2026-06-18T20:00:00-05:00","status":{"short":"NS"}},"league":{"round":"Grupo A"},"teams":{"home":{"name":"México","logo":"https://flagcdn.com/w80/mx.png"},"away":{"name":"Corea del Sur","logo":"https://flagcdn.com/w80/kr.png"}},"goals":{"home":null,"away":null}},
            {"fixture":{"id":29,"date":"2026-06-19T14:00:00-05:00","status":{"short":"NS"}},"league":{"round":"Grupo D"},"teams":{"home":{"name":"Estados Unidos","logo":"https://flagcdn.com/w80/us.png"},"away":{"name":"Australia","logo":"https://flagcdn.com/w80/au.png"}},"goals":{"home":null,"away":null}},
            {"fixture":{"id":30,"date":"2026-06-19T17:00:00-05:00","status":{"short":"NS"}},"league":{"round":"Grupo C"},"teams":{"home":{"name":"Escocia","logo":"https://flagcdn.com/w80/gb-sct.png"},"away":{"name":"Marruecos","logo":"https://flagcdn.com/w80/ma.png"}},"goals":{"home":null,"away":null}},
            {"fixture":{"id":31,"date":"2026-06-19T19:30:00-05:00","status":{"short":"NS"}},"league":{"round":"Grupo C"},"teams":{"home":{"name":"Brasil","logo":"https://flagcdn.com/w80/br.png"},"away":{"name":"Haití","logo":"https://flagcdn.com/w80/ht.png"}},"goals":{"home":null,"away":null}},
            {"fixture":{"id":32,"date":"2026-06-19T22:00:00-05:00","status":{"short":"NS"}},"league":{"round":"Grupo D"},"teams":{"home":{"name":"Turquía","logo":"https://flagcdn.com/w80/tr.png"},"away":{"name":"Paraguay","logo":"https://flagcdn.com/w80/py.png"}},"goals":{"home":null,"away":null}},
            {"fixture":{"id":33,"date":"2026-06-20T12:00:00-05:00","status":{"short":"NS"}},"league":{"round":"Grupo F"},"teams":{"home":{"name":"Países Bajos","logo":"https://flagcdn.com/w80/nl.png"},"away":{"name":"Suecia","logo":"https://flagcdn.com/w80/se.png"}},"goals":{"home":null,"away":null}},
            {"fixture":{"id":34,"date":"2026-06-20T15:00:00-05:00","status":{"short":"NS"}},"league":{"round":"Grupo E"},"teams":{"home":{"name":"Alemania","logo":"https://flagcdn.com/w80/de.png"},"away":{"name":"Costa de Marfil","logo":"https://flagcdn.com/w80/ci.png"}},"goals":{"home":null,"away":null}},
            {"fixture":{"id":35,"date":"2026-06-20T19:00:00-05:00","status":{"short":"NS"}},"league":{"round":"Grupo E"},"teams":{"home":{"name":"Ecuador","logo":"https://flagcdn.com/w80/ec.png"},"away":{"name":"Curazao","logo":"https://flagcdn.com/w80/cw.png"}},"goals":{"home":null,"away":null}},
            {"fixture":{"id":36,"date":"2026-06-20T23:00:00-05:00","status":{"short":"NS"}},"league":{"round":"Grupo F"},"teams":{"home":{"name":"Túnez","logo":"https://flagcdn.com/w80/tn.png"},"away":{"name":"Japón","logo":"https://flagcdn.com/w80/jp.png"}},"goals":{"home":null,"away":null}},
            {"fixture":{"id":37,"date":"2026-06-21T11:00:00-05:00","status":{"short":"NS"}},"league":{"round":"Grupo H"},"teams":{"home":{"name":"España","logo":"https://flagcdn.com/w80/es.png"},"away":{"name":"Arabia Saudita","logo":"https://flagcdn.com/w80/sa.png"}},"goals":{"home":null,"away":null}},
            {"fixture":{"id":38,"date":"2026-06-21T14:00:00-05:00","status":{"short":"NS"}},"league":{"round":"Grupo G"},"teams":{"home":{"name":"Bélgica","logo":"https://flagcdn.com/w80/be.png"},"away":{"name":"Irán","logo":"https://flagcdn.com/w80/ir.png"}},"goals":{"home":null,"away":null}},
            {"fixture":{"id":39,"date":"2026-06-21T17:00:00-05:00","status":{"short":"NS"}},"league":{"round":"Grupo H"},"teams":{"home":{"name":"Uruguay","logo":"https://flagcdn.com/w80/uy.png"},"away":{"name":"Cabo Verde","logo":"https://flagcdn.com/w80/cv.png"}},"goals":{"home":null,"away":null}},
            {"fixture":{"id":40,"date":"2026-06-21T20:00:00-05:00","status":{"short":"NS"}},"league":{"round":"Grupo G"},"teams":{"home":{"name":"Nueva Zelanda","logo":"https://flagcdn.com/w80/nz.png"},"away":{"name":"Egipto","logo":"https://flagcdn.com/w80/eg.png"}},"goals":{"home":null,"away":null}},
            {"fixture":{"id":41,"date":"2026-06-22T12:00:00-05:00","status":{"short":"NS"}},"league":{"round":"Grupo J"},"teams":{"home":{"name":"Argentina","logo":"https://flagcdn.com/w80/ar.png"},"away":{"name":"Austria","logo":"https://flagcdn.com/w80/at.png"}},"goals":{"home":null,"away":null}},
            {"fixture":{"id":42,"date":"2026-06-22T16:00:00-05:00","status":{"short":"NS"}},"league":{"round":"Grupo I"},"teams":{"home":{"name":"Francia","logo":"https://flagcdn.com/w80/fr.png"},"away":{"name":"Irak","logo":"https://flagcdn.com/w80/iq.png"}},"goals":{"home":null,"away":null}},
            {"fixture":{"id":43,"date":"2026-06-22T19:00:00-05:00","status":{"short":"NS"}},"league":{"round":"Grupo I"},"teams":{"home":{"name":"Noruega","logo":"https://flagcdn.com/w80/no.png"},"away":{"name":"Senegal","logo":"https://flagcdn.com/w80/sn.png"}},"goals":{"home":null,"away":null}},
            {"fixture":{"id":44,"date":"2026-06-22T22:00:00-05:00","status":{"short":"NS"}},"league":{"round":"Grupo J"},"teams":{"home":{"name":"Jordania","logo":"https://flagcdn.com/w80/jo.png"},"away":{"name":"Argelia","logo":"https://flagcdn.com/w80/dz.png"}},"goals":{"home":null,"away":null}},
            {"fixture":{"id":45,"date":"2026-06-23T12:00:00-05:00","status":{"short":"NS"}},"league":{"round":"Grupo K"},"teams":{"home":{"name":"Portugal","logo":"https://flagcdn.com/w80/pt.png"},"away":{"name":"Uzbekistán","logo":"https://flagcdn.com/w80/uz.png"}},"goals":{"home":null,"away":null}},
            {"fixture":{"id":46,"date":"2026-06-23T15:00:00-05:00","status":{"short":"NS"}},"league":{"round":"Grupo L"},"teams":{"home":{"name":"Inglaterra","logo":"https://flagcdn.com/w80/gb-eng.png"},"away":{"name":"Ghana","logo":"https://flagcdn.com/w80/gh.png"}},"goals":{"home":null,"away":null}},
            {"fixture":{"id":47,"date":"2026-06-23T18:00:00-05:00","status":{"short":"NS"}},"league":{"round":"Grupo L"},"teams":{"home":{"name":"Panamá","logo":"https://flagcdn.com/w80/pa.png"},"away":{"name":"Croacia","logo":"https://flagcdn.com/w80/hr.png"}},"goals":{"home":null,"away":null}},
            {"fixture":{"id":48,"date":"2026-06-23T21:00:00-05:00","status":{"short":"NS"}},"league":{"round":"Grupo K"},"teams":{"home":{"name":"Colombia","logo":"https://flagcdn.com/w80/co.png"},"away":{"name":"RD Congo","logo":"https://flagcdn.com/w80/cd.png"}},"goals":{"home":null,"away":null}},
            {"fixture":{"id":49,"date":"2026-06-24T14:00:00-05:00","status":{"short":"NS"}},"league":{"round":"Grupo B"},"teams":{"home":{"name":"Suiza","logo":"https://flagcdn.com/w80/ch.png"},"away":{"name":"Canadá","logo":"https://flagcdn.com/w80/ca.png"}},"goals":{"home":null,"away":null}},
            {"fixture":{"id":50,"date":"2026-06-24T14:00:00-05:00","status":{"short":"NS"}},"league":{"round":"Grupo B"},"teams":{"home":{"name":"Bosnia y Herzegovina","logo":"https://flagcdn.com/w80/ba.png"},"away":{"name":"Catar","logo":"https://flagcdn.com/w80/qa.png"}},"goals":{"home":null,"away":null}},
            {"fixture":{"id":51,"date":"2026-06-24T17:00:00-05:00","status":{"short":"NS"}},"league":{"round":"Grupo C"},"teams":{"home":{"name":"Marruecos","logo":"https://flagcdn.com/w80/ma.png"},"away":{"name":"Haití","logo":"https://flagcdn.com/w80/ht.png"}},"goals":{"home":null,"away":null}},
            {"fixture":{"id":52,"date":"2026-06-24T17:00:00-05:00","status":{"short":"NS"}},"league":{"round":"Grupo C"},"teams":{"home":{"name":"Escocia","logo":"https://flagcdn.com/w80/gb-sct.png"},"away":{"name":"Brasil","logo":"https://flagcdn.com/w80/br.png"}},"goals":{"home":null,"away":null}},
            {"fixture":{"id":53,"date":"2026-06-24T20:00:00-05:00","status":{"short":"NS"}},"league":{"round":"Grupo A"},"teams":{"home":{"name":"Sudáfrica","logo":"https://flagcdn.com/w80/za.png"},"away":{"name":"Corea del Sur","logo":"https://flagcdn.com/w80/kr.png"}},"goals":{"home":null,"away":null}},
            {"fixture":{"id":54,"date":"2026-06-24T20:00:00-05:00","status":{"short":"NS"}},"league":{"round":"Grupo A"},"teams":{"home":{"name":"Chequia","logo":"https://flagcdn.com/w80/cz.png"},"away":{"name":"México","logo":"https://flagcdn.com/w80/mx.png"}},"goals":{"home":null,"away":null}},
            {"fixture":{"id":55,"date":"2026-06-25T15:00:00-05:00","status":{"short":"NS"}},"league":{"round":"Grupo E"},"teams":{"home":{"name":"Curazao","logo":"https://flagcdn.com/w80/cw.png"},"away":{"name":"Costa de Marfil","logo":"https://flagcdn.com/w80/ci.png"}},"goals":{"home":null,"away":null}},
            {"fixture":{"id":56,"date":"2026-06-25T15:00:00-05:00","status":{"short":"NS"}},"league":{"round":"Grupo E"},"teams":{"home":{"name":"Ecuador","logo":"https://flagcdn.com/w80/ec.png"},"away":{"name":"Alemania","logo":"https://flagcdn.com/w80/de.png"}},"goals":{"home":null,"away":null}},
            {"fixture":{"id":57,"date":"2026-06-25T18:00:00-05:00","status":{"short":"NS"}},"league":{"round":"Grupo F"},"teams":{"home":{"name":"Túnez","logo":"https://flagcdn.com/w80/tn.png"},"away":{"name":"Países Bajos","logo":"https://flagcdn.com/w80/nl.png"}},"goals":{"home":null,"away":null}},
            {"fixture":{"id":58,"date":"2026-06-25T18:00:00-05:00","status":{"short":"NS"}},"league":{"round":"Grupo F"},"teams":{"home":{"name":"Japón","logo":"https://flagcdn.com/w80/jp.png"},"away":{"name":"Suecia","logo":"https://flagcdn.com/w80/se.png"}},"goals":{"home":null,"away":null}},
            {"fixture":{"id":59,"date":"2026-06-25T21:00:00-05:00","status":{"short":"NS"}},"league":{"round":"Grupo D"},"teams":{"home":{"name":"Turquía","logo":"https://flagcdn.com/w80/tr.png"},"away":{"name":"Estados Unidos","logo":"https://flagcdn.com/w80/us.png"}},"goals":{"home":null,"away":null}},
            {"fixture":{"id":60,"date":"2026-06-25T21:00:00-05:00","status":{"short":"NS"}},"league":{"round":"Grupo D"},"teams":{"home":{"name":"Paraguay","logo":"https://flagcdn.com/w80/py.png"},"away":{"name":"Australia","logo":"https://flagcdn.com/w80/au.png"}},"goals":{"home":null,"away":null}},
            {"fixture":{"id":61,"date":"2026-06-26T14:00:00-05:00","status":{"short":"NS"}},"league":{"round":"Grupo I"},"teams":{"home":{"name":"Noruega","logo":"https://flagcdn.com/w80/no.png"},"away":{"name":"Francia","logo":"https://flagcdn.com/w80/fr.png"}},"goals":{"home":null,"away":null}},
            {"fixture":{"id":62,"date":"2026-06-26T14:00:00-05:00","status":{"short":"NS"}},"league":{"round":"Grupo I"},"teams":{"home":{"name":"Senegal","logo":"https://flagcdn.com/w80/sn.png"},"away":{"name":"Irak","logo":"https://flagcdn.com/w80/iq.png"}},"goals":{"home":null,"away":null}},
            {"fixture":{"id":63,"date":"2026-06-26T19:00:00-05:00","status":{"short":"NS"}},"league":{"round":"Grupo H"},"teams":{"home":{"name":"Cabo Verde","logo":"https://flagcdn.com/w80/cv.png"},"away":{"name":"Arabia Saudita","logo":"https://flagcdn.com/w80/sa.png"}},"goals":{"home":null,"away":null}},
            {"fixture":{"id":64,"date":"2026-06-26T19:00:00-05:00","status":{"short":"NS"}},"league":{"round":"Grupo H"},"teams":{"home":{"name":"Uruguay","logo":"https://flagcdn.com/w80/uy.png"},"away":{"name":"España","logo":"https://flagcdn.com/w80/es.png"}},"goals":{"home":null,"away":null}},
            {"fixture":{"id":65,"date":"2026-06-26T22:00:00-05:00","status":{"short":"NS"}},"league":{"round":"Grupo G"},"teams":{"home":{"name":"Nueva Zelanda","logo":"https://flagcdn.com/w80/nz.png"},"away":{"name":"Bélgica","logo":"https://flagcdn.com/w80/be.png"}},"goals":{"home":null,"away":null}},
            {"fixture":{"id":66,"date":"2026-06-26T22:00:00-05:00","status":{"short":"NS"}},"league":{"round":"Grupo G"},"teams":{"home":{"name":"Egipto","logo":"https://flagcdn.com/w80/eg.png"},"away":{"name":"Irán","logo":"https://flagcdn.com/w80/ir.png"}},"goals":{"home":null,"away":null}},
            {"fixture":{"id":67,"date":"2026-06-27T16:00:00-05:00","status":{"short":"NS"}},"league":{"round":"Grupo L"},"teams":{"home":{"name":"Panamá","logo":"https://flagcdn.com/w80/pa.png"},"away":{"name":"Inglaterra","logo":"https://flagcdn.com/w80/gb-eng.png"}},"goals":{"home":null,"away":null}},
            {"fixture":{"id":68,"date":"2026-06-27T16:00:00-05:00","status":{"short":"NS"}},"league":{"round":"Grupo L"},"teams":{"home":{"name":"Croacia","logo":"https://flagcdn.com/w80/hr.png"},"away":{"name":"Ghana","logo":"https://flagcdn.com/w80/gh.png"}},"goals":{"home":null,"away":null}},
            {"fixture":{"id":69,"date":"2026-06-27T18:30:00-05:00","status":{"short":"NS"}},"league":{"round":"Grupo K"},"teams":{"home":{"name":"Colombia","logo":"https://flagcdn.com/w80/co.png"},"away":{"name":"Portugal","logo":"https://flagcdn.com/w80/pt.png"}},"goals":{"home":null,"away":null}},
            {"fixture":{"id":70,"date":"2026-06-27T18:30:00-05:00","status":{"short":"NS"}},"league":{"round":"Grupo K"},"teams":{"home":{"name":"RD Congo","logo":"https://flagcdn.com/w80/cd.png"},"away":{"name":"Uzbekistán","logo":"https://flagcdn.com/w80/uz.png"}},"goals":{"home":null,"away":null}},
            {"fixture":{"id":71,"date":"2026-06-27T21:00:00-05:00","status":{"short":"NS"}},"league":{"round":"Grupo J"},"teams":{"home":{"name":"Argelia","logo":"https://flagcdn.com/w80/dz.png"},"away":{"name":"Austria","logo":"https://flagcdn.com/w80/at.png"}},"goals":{"home":null,"away":null}},
            {"fixture":{"id":72,"date":"2026-06-27T21:00:00-05:00","status":{"short":"NS"}},"league":{"round":"Grupo J"},"teams":{"home":{"name":"Jordania","logo":"https://flagcdn.com/w80/jo.png"},"away":{"name":"Argentina","logo":"https://flagcdn.com/w80/ar.png"}},"goals":{"home":null,"away":null}}
        ]';

        // Decodificamos el JSON a un array asociativo de PHP
        $partidos = json_decode($jsonPartidos, true);

        // Recorremos el array y lo insertamos en la tabla
        foreach ($partidos as $partido) {

            // Determinamos el estado según el "short" del JSON (FT = Finalizado, NS = Programado)
            $estado = 'Programado';
            if ($partido['fixture']['status']['short'] === 'FT') {
                $estado = 'Finalizado';
            }

            // ... dentro del foreach en PartidoSeeder.php
            Partido::updateOrCreate(
                ['id' => $partido['fixture']['id']],
                [
                    'equipo_local' => $partido['teams']['home']['name'],
                    'equipo_visitante' => $partido['teams']['away']['name'],

                    // --- MAPEO DE NUEVOS CAMPOS ---
                    'logo_local' => $partido['teams']['home']['logo'],
                    'logo_visitante' => $partido['teams']['away']['logo'],
                    'grupo' => $partido['league']['round'],
                    // ------------------------------

                    'fecha_inicio' => Carbon::parse($partido['fixture']['date'])->format('Y-m-d H:i:s'),
                    'estado' => $estado,
                    'goles_local_real' => $partido['goals']['home'],
                    'goles_visitante_real' => $partido['goals']['away'],
                ]
            );
        }
    }
}
