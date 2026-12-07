<?php
defined('ABSPATH') || exit;
return json_decode(<<<'PUZZLE_JSON'
{
  "schema": 1,
  "id": "prvi-kljuc",
  "version": 4,
  "title": {
    "sr": "Stolarev zavet",
    "en": "The joiner’s vow"
  },
  "story": {
    "sr": "Prednja i bočna letvica povezane su zapornim jezičkom. Usek određuje kada druga letvica sme da prođe.",
    "en": "The front and side rails share a retaining dog. The notch determines when the second rail can pass."
  },
  "hint": {
    "sr": "Kratki hod prednje letvice oslobađa bočnu. Tek tada možeš nastaviti prvi hod.",
    "en": "The front rail’s short movement releases the side rail. Only then can the first rail travel farther."
  },
  "artifact": {
    "sr": "Mesingani ključ",
    "en": "Brass key"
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
        -0.32,
        0.47,
        1.14
      ],
      "size": [
        1.7,
        0.34,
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
        "motion": {
          "mode": "translate",
          "axis": "x",
          "travel": 0.55
        },
        "mark": "Ⅰ"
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
        0.3,
        0
      ],
      "size": [
        1.3,
        0.42,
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
          "requires": {
            "slide": 1
          }
        }
      ],
      "appearance": "panel",
      "visual": {
        "face": "right",
        "motion": {
          "mode": "translate",
          "axis": "z",
          "travel": 0.3
        },
        "mark": "Ⅱ"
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
        -0.75,
        0.47,
        1.04
      ],
      "size": [
        0.16,
        0.16,
        0.16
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
          "requires": {
            "slide": 2
          }
        }
      ],
      "appearance": "bolt",
      "visual": {
        "face": "front",
        "motion": {
          "mode": "translate",
          "axis": "z",
          "travel": 0.16
        }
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
    "sr": "Prati vođice, oslonce i mesta na kojima se delovi dodiruju.",
    "en": "Follow the guides, supports and points where the parts meet."
  },
  "construction": {
    "shape": "joinery",
    "finish": "walnut",
    "treasure": "key",
    "marks": [
      "Ⅰ → Ⅱ → Ⅰ",
      "↔"
    ],
    "assembly": "linked-v1"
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
