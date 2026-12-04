<?php
defined('ABSPATH') || exit;
return json_decode(<<<'PUZZLE_JSON'
{
  "schema": 1,
  "id": "zaboravljeni-sef",
  "version": 2,
  "title": {
    "sr": "Zaboravljeni sef",
    "en": "The Forgotten Safe"
  },
  "story": {
    "sr": "Poluga, brava i brojčanik čuvaju isto obećanje.",
    "en": "A lever, lock and dial guard the same promise."
  },
  "hint": {
    "sr": "Prvo potraži polugu sa strane.",
    "en": "First find the lever on the side."
  },
  "artifact": {
    "sr": "Srebrni list",
    "en": "Silver Leaf"
  },
  "difficulty": "hard",
  "material": "stone",
  "parts": [
    {
      "id": "screw",
      "type": "rotator",
      "appearance": "screw",
      "label": {
        "sr": "Mesingani šraf",
        "en": "Brass screw"
      },
      "position": [
        0,
        -0.5,
        1.16
      ],
      "size": [
        0.4,
        0.4,
        0.15
      ],
      "max": 2,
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
        },
        {
          "id": "to-2-from-1",
          "from": 1,
          "to": 2,
          "requires": {}
        },
        {
          "id": "to-1-from-2",
          "from": 2,
          "to": 1,
          "requires": {}
        }
      ]
    },
    {
      "id": "lever",
      "type": "lever",
      "label": {
        "sr": "Bočna poluga",
        "en": "Side lever"
      },
      "position": [
        1.55,
        0.15,
        0
      ],
      "size": [
        0.18,
        0.65,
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
            "screw": 2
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
      "id": "lock",
      "type": "lock",
      "label": {
        "sr": "Prednja brava",
        "en": "Front lock"
      },
      "position": [
        -0.6,
        0.1,
        1.14
      ],
      "size": [
        0.42,
        0.42,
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
            "lever": 1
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
      "id": "dial",
      "type": "rotator",
      "label": {
        "sr": "Brojčanik",
        "en": "Dial"
      },
      "position": [
        0.6,
        0.1,
        1.14
      ],
      "size": [
        0.65,
        0.65,
        0.2
      ],
      "max": 4,
      "initial": 0,
      "actions": [
        {
          "id": "to-1-from-0",
          "from": 0,
          "to": 1,
          "requires": {
            "lock": 1,
            "lever": 0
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
            "lock": 1,
            "lever": 0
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
            "lock": 1,
            "lever": 0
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
            "lock": 1,
            "lever": 0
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
      "id": "pin",
      "type": "removable",
      "label": {
        "sr": "Sigurnosni klin",
        "en": "Safety pin"
      },
      "position": [
        0,
        0.2,
        -1.14
      ],
      "size": [
        0.2,
        0.5,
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
            "dial": 3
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
            "pin": 1,
            "lock": 1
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
    "sr": "Poluga otvara bravu. Brojčanik broji strane trougla, dok se poluga odmara.",
    "en": "The lever releases the lock. The dial counts a triangle’s sides while the lever rests."
  }
}
PUZZLE_JSON
, true);
