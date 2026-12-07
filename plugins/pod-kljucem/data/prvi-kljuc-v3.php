<?php
defined('ABSPATH') || exit;
return json_decode(<<<'PUZZLE_JSON'
{
  "schema": 1,
  "id": "prvi-kljuc",
  "version": 3,
  "title": {
    "sr": "Stolarev zavet",
    "en": "The joiner’s vow"
  },
  "story": {
    "sr": "Dva lastina repa čuvaju poklopac. Mali useci na drvetu pokazuju redosled.",
    "en": "Two dovetails guard the lid. Small cuts in the wood show their order."
  },
  "hint": {
    "sr": "Kratki hod prednje letvice oslobađa bočnu. Tek tada možeš nastaviti prvi hod.",
    "en": "The front rail’s short movement releases the side rail. Only then can the first rail travel farther."
  },
  "artifact": {
    "sr": "Mesingano pero",
    "en": "Brass Feather"
  },
  "difficulty": "easy",
  "material": "wood",
  "parts": [
    {
      "id": "slide",
      "label": {
        "sr": "Prednja lastina letvica",
        "en": "Front dovetail rail"
      },
      "type": "slider",
      "max": 2,
      "initial": 0,
      "position": [
        -0.3,
        -0.28,
        1.15
      ],
      "size": [
        1.5,
        0.36,
        0.14
      ],
      "actions": [
        {
          "id": "0-to-1",
          "from": 0,
          "to": 1,
          "requires": {}
        },
        {
          "id": "1-to-0",
          "from": 1,
          "to": 0,
          "requires": {}
        },
        {
          "id": "1-to-2",
          "from": 1,
          "to": 2,
          "requires": {
            "side": 1
          }
        },
        {
          "id": "2-to-1",
          "from": 2,
          "to": 1,
          "requires": {}
        }
      ],
      "appearance": "panel",
      "visual": {
        "face": "front",
        "mark": "Ⅰ",
        "motion": {
          "mode": "translate",
          "axis": "x",
          "travel": 0.9
        }
      }
    },
    {
      "id": "side",
      "label": {
        "sr": "Bočni panel",
        "en": "Side panel"
      },
      "type": "slider",
      "max": 1,
      "initial": 0,
      "position": [
        1.51,
        0,
        0
      ],
      "size": [
        1.3,
        0.55,
        0.12
      ],
      "actions": [
        {
          "id": "0-to-1",
          "from": 0,
          "to": 1,
          "requires": {
            "slide": 1
          }
        },
        {
          "id": "1-to-0",
          "from": 1,
          "to": 0,
          "requires": {}
        }
      ],
      "appearance": "panel",
      "visual": {
        "face": "right",
        "mark": "Ⅱ",
        "motion": {
          "mode": "translate",
          "axis": "z",
          "travel": 0.6
        }
      }
    },
    {
      "id": "pin",
      "label": {
        "sr": "Skriveni graničnik",
        "en": "Hidden stop pin"
      },
      "type": "removable",
      "max": 1,
      "initial": 0,
      "position": [
        -0.4,
        -0.28,
        1.16
      ],
      "size": [
        0.18,
        0.22,
        0.18
      ],
      "actions": [
        {
          "id": "0-to-1",
          "from": 0,
          "to": 1,
          "requires": {
            "slide": 2
          }
        },
        {
          "id": "1-to-0",
          "from": 1,
          "to": 0,
          "requires": {}
        }
      ],
      "appearance": "bolt",
      "visual": {
        "face": "front",
        "mark": "",
        "motion": {
          "mode": "translate",
          "axis": "z",
          "travel": 0.6
        }
      },
      "reveal": {
        "slide": 2
      }
    },
    {
      "id": "lid",
      "label": {
        "sr": "Poklopac komore",
        "en": "Chamber lid"
      },
      "type": "hinge",
      "max": 1,
      "initial": 0,
      "position": [
        0,
        0.9,
        0
      ],
      "size": [
        2.8,
        0.18,
        2.05
      ],
      "actions": [
        {
          "id": "0-to-1",
          "from": 0,
          "to": 1,
          "requires": {
            "pin": 1,
            "slide": 2,
            "side": 1
          }
        },
        {
          "id": "1-to-0",
          "from": 1,
          "to": 0,
          "requires": {}
        }
      ],
      "appearance": "mechanism",
      "visual": {
        "face": "front",
        "mark": "",
        "motion": {
          "mode": "rotate",
          "axis": "x",
          "travel": -1.5,
          "pivot": [
            0,
            0,
            -1.02
          ]
        }
      }
    }
  ],
  "win": {
    "lid": 1
  },
  "author": "Đorđe Cvjetan",
  "license": "Original procedural content; project license",
  "sources": [
    "Original procedural design; principles researched, no third-party model or drawing copied."
  ],
  "reviewed_on": "2026-12-07",
  "fiction": true,
  "practice": false,
  "inscription": {
    "sr": "Gravure i useci pripadaju istom mehanizmu.",
    "en": "The engravings and notches belong to the same mechanism."
  },
  "construction": {
    "shape": "joinery",
    "finish": "walnut",
    "treasure": "key",
    "marks": [
      "Ⅰ → Ⅱ → Ⅰ",
      "↔"
    ]
  },
  "interlocks": [
    {
      "when": {
        "slide": 0
      },
      "requires": {
        "side": 0
      }
    },
    {
      "when": {
        "pin": 1
      },
      "requires": {
        "slide": 2
      }
    },
    {
      "when": {
        "lid": 1
      },
      "requires": {
        "pin": 1,
        "slide": 2,
        "side": 1
      }
    }
  ],
  "channels": []
}
PUZZLE_JSON
,true);
