<?php
defined('ABSPATH') || exit;
return json_decode(<<<'PUZZLE_JSON'
{
  "schema": 1,
  "id": "alhemicareva-tajna",
  "version": 2,
  "title": {
    "sr": "Alhemičareva tajna",
    "en": "The Alchemist’s Secret"
  },
  "story": {
    "sr": "Slojevi čuvaju malu iskru svetlosti.",
    "en": "Layers conceal a small spark of light."
  },
  "hint": {
    "sr": "Gornja bočna ploča oslobađa polugu.",
    "en": "The side panel frees the lever."
  },
  "artifact": {
    "sr": "Iskra u kristalu",
    "en": "Crystal Spark"
  },
  "difficulty": "hard",
  "material": "brass",
  "parts": [
    {
      "id": "cord",
      "type": "removable",
      "appearance": "cord",
      "label": {
        "sr": "Vezica",
        "en": "Binding cord"
      },
      "position": [
        0,
        -0.48,
        1.2
      ],
      "size": [
        2.55,
        0.1,
        0.1
      ],
      "max": 1,
      "initial": 0,
      "actions": [
        {
          "id": "to-1-from-0",
          "from": 0,
          "to": 1,
          "requires": {}
        }
      ]
    },
    {
      "id": "slide",
      "type": "slider",
      "label": {
        "sr": "Bočna ploča",
        "en": "Side panel"
      },
      "position": [
        -1.52,
        0.1,
        0
      ],
      "size": [
        0.16,
        0.35,
        0.8
      ],
      "max": 1,
      "initial": 0,
      "actions": [
        {
          "id": "to-1-from-0",
          "from": 0,
          "to": 1,
          "requires": {}
        },
        {
          "id": "to-0-from-1",
          "from": 1,
          "to": 0,
          "requires": {}
        }
      ]
    },
    {
      "id": "lever",
      "type": "lever",
      "label": {
        "sr": "Skrivena poluga",
        "en": "Hidden lever"
      },
      "position": [
        -1.52,
        0.45,
        -0.6
      ],
      "size": [
        0.16,
        0.55,
        0.16
      ],
      "max": 1,
      "initial": 0,
      "actions": [
        {
          "id": "to-1-from-0",
          "from": 0,
          "to": 1,
          "requires": {
            "slide": 1,
            "cord": 1
          }
        },
        {
          "id": "to-0-from-1",
          "from": 1,
          "to": 0,
          "requires": {}
        }
      ],
      "reveal": {
        "slide": 1
      }
    },
    {
      "id": "ring",
      "type": "rotator",
      "label": {
        "sr": "Alhemijski prsten",
        "en": "Alchemy ring"
      },
      "position": [
        0,
        0.15,
        1.14
      ],
      "size": [
        0.8,
        0.8,
        0.18
      ],
      "max": 4,
      "initial": 0,
      "actions": [
        {
          "id": "to-1-from-0",
          "from": 0,
          "to": 1,
          "requires": {
            "lever": 1
          }
        },
        {
          "id": "to-0-from-1",
          "from": 1,
          "to": 0,
          "requires": {}
        },
        {
          "id": "to-2-from-1",
          "from": 1,
          "to": 2,
          "requires": {
            "lever": 1
          }
        },
        {
          "id": "to-1-from-2",
          "from": 2,
          "to": 1,
          "requires": {}
        },
        {
          "id": "to-3-from-2",
          "from": 2,
          "to": 3,
          "requires": {
            "lever": 1
          }
        },
        {
          "id": "to-2-from-3",
          "from": 3,
          "to": 2,
          "requires": {}
        },
        {
          "id": "to-4-from-3",
          "from": 3,
          "to": 4,
          "requires": {
            "lever": 1
          }
        },
        {
          "id": "to-3-from-4",
          "from": 4,
          "to": 3,
          "requires": {}
        }
      ]
    },
    {
      "id": "button",
      "type": "button",
      "label": {
        "sr": "Zadnje dugme",
        "en": "Rear button"
      },
      "position": [
        0,
        0.1,
        -1.15
      ],
      "size": [
        0.4,
        0.4,
        0.2
      ],
      "max": 1,
      "initial": 0,
      "actions": [
        {
          "id": "to-1-from-0",
          "from": 0,
          "to": 1,
          "requires": {
            "ring": 4,
            "slide": 0
          }
        },
        {
          "id": "to-0-from-1",
          "from": 1,
          "to": 0,
          "requires": {}
        }
      ]
    },
    {
      "id": "key",
      "type": "removable",
      "label": {
        "sr": "Srebrni klin",
        "en": "Silver pin"
      },
      "position": [
        1.52,
        0.25,
        0
      ],
      "size": [
        0.18,
        0.45,
        0.18
      ],
      "max": 1,
      "initial": 0,
      "actions": [
        {
          "id": "to-1-from-0",
          "from": 0,
          "to": 1,
          "requires": {
            "button": 1
          }
        },
        {
          "id": "to-0-from-1",
          "from": 1,
          "to": 0,
          "requires": {}
        }
      ]
    },
    {
      "id": "lid",
      "type": "hinge",
      "label": {
        "sr": "Poklopac",
        "en": "Lid"
      },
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
      "max": 1,
      "initial": 0,
      "actions": [
        {
          "id": "to-1-from-0",
          "from": 0,
          "to": 1,
          "requires": {
            "key": 1
          }
        },
        {
          "id": "to-0-from-1",
          "from": 1,
          "to": 0,
          "requires": {}
        }
      ]
    }
  ],
  "win": {
    "lid": 1
  },
  "author": "Đorđe Cvjetan",
  "license": "Original procedural content; project license",
  "sources": [],
  "reviewed_on": "2026-12-04",
  "fiction": true,
  "practice": false,
  "inscription": {
    "sr": "Četiri strane sveta bude dugme. Bočna ploča tada mora biti kod kuće.",
    "en": "Four compass points awaken the button. The side panel must then be home."
  }
}
PUZZLE_JSON
, true);
